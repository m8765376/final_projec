<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;
use App\Models\FeeStructure;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $paymentService) {}

    public function index(Request $request)
    {
        $schoolId = $request->user()->school_id;

        $payments = Payment::where('school_id', $schoolId)
            ->with(['student.user', 'feeStructure'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->search, function ($q, $search) {
                $q->whereHas('student.user', fn ($uq) =>
                    $uq->where('name', 'like', "%{$search}%")
                );
            })
            ->latest()
            ->paginate(15);

        $stats = $this->paymentService->getPaymentStats($schoolId);

        return view('payments.index', compact('payments', 'stats'));
    }

    public function create()
    {
        $user = auth()->user();
        $students = Student::where('school_id', $user->school_id)->with('user')->get();
        $feeStructures = FeeStructure::where('school_id', $user->school_id)->get();

        return view('payments.create', compact('students', 'feeStructures'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'fee_structure_id' => 'nullable|exists:fee_structures,id',
            'amount' => 'required|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|in:cash,bank_transfer,card,online',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $data['school_id'] = $request->user()->school_id;

        $payment = $this->paymentService->createPayment($data);

        return redirect()->route('payments.show', $payment)
            ->with('success', 'Payment created successfully.');
    }

    public function show(Payment $payment)
    {
        $payment->load(['student.user', 'feeStructure']);
        return view('payments.show', compact('payment'));
    }

    public function recordPayment(Request $request, Payment $payment)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'nullable|in:cash,bank_transfer,card,online',
        ]);

        $this->paymentService->recordPayment($payment, $request->amount, $request->payment_method);

        return back()->with('success', 'Payment recorded successfully.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')
            ->with('success', 'Payment deleted successfully.');
    }
}
