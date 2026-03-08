<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;
use App\Models\FeeStructure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = $this->getSchoolId();
        $query = Payment::where('school_id', $schoolId)->with(['student.user']);

        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('student_id')) $query->where('student_id', $request->student_id);

        $payments = $query->latest()->paginate(20);
        $stats = [
            'total' => Payment::where('school_id', $schoolId)->sum('amount'),
            'paid' => Payment::where('school_id', $schoolId)->where('status', 'paid')->sum('paid_amount'),
            'pending' => Payment::where('school_id', $schoolId)->whereIn('status', ['pending', 'partial'])->sum('balance'),
            'overdue' => Payment::where('school_id', $schoolId)->where('status', 'overdue')->sum('balance'),
        ];

        return view('payments.index', compact('payments', 'stats'));
    }

    public function create()
    {
        $schoolId = $this->getSchoolId();
        $students = Student::where('school_id', $schoolId)->where('status', 'active')->with('user')->get();
        $feeStructures = FeeStructure::where('school_id', $schoolId)->where('is_active', true)->get();

        return view('payments.create', compact('students', 'feeStructures'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'fee_structure_id' => 'nullable|exists:fee_structures,id',
            'amount' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'due_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        Payment::create([
            'school_id' => $this->getSchoolId(),
            'student_id' => $request->student_id,
            'fee_structure_id' => $request->fee_structure_id,
            'amount' => $request->amount,
            'discount' => $request->discount ?? 0,
            'due_date' => $request->due_date,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        return redirect()->route('payments.index')->with('success', 'تم إنشاء الفاتورة بنجاح');
    }

    public function show(Payment $payment)
    {
        $payment->load(['student.user', 'feeStructure', 'installments', 'receivedBy']);
        return view('payments.show', compact('payment'));
    }

    public function recordPayment(Request $request, Payment $payment)
    {
        $request->validate([
            'paid_amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string',
            'transaction_id' => 'nullable|string',
        ]);

        $newPaidAmount = $payment->paid_amount + $request->paid_amount;
        $newBalance = $payment->amount - $payment->discount - $newPaidAmount;

        $status = 'partial';
        if ($newBalance <= 0) {
            $status = 'paid';
            $newBalance = 0;
        }

        $payment->update([
            'paid_amount' => $newPaidAmount,
            'balance' => $newBalance,
            'status' => $status,
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
            'paid_date' => now(),
            'received_by' => Auth::id(),
        ]);

        return back()->with('success', 'تم تسجيل الدفعة بنجاح');
    }

    public function destroy(Payment $payment)
    {
        $payment->update(['status' => 'cancelled']);
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'تم إلغاء الفاتورة بنجاح');
    }
}
