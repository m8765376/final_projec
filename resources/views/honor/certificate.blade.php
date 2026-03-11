<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Honor Certificate</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>@media print { body { -webkit-print-color-adjust: exact; print-color-adjust: exact; } }</style>
</head>
<body class="bg-gray-100 p-8">
<div class="max-w-3xl mx-auto bg-white border-8 border-double border-yellow-500 p-12 text-center" id="certificate">
    <div class="border-4 border-yellow-300 p-8">
        <div class="text-yellow-600 text-6xl mb-4"><i class="fas fa-award"></i></div>
        <h1 class="text-4xl font-bold text-gray-800 mb-2" style="font-family: serif">Certificate of Honor</h1>
        <div class="w-32 h-1 bg-yellow-500 mx-auto my-4"></div>
        <p class="text-gray-600 text-lg mb-4">This is to certify that</p>
        <h2 class="text-3xl font-bold text-blue-800 mb-4" style="font-family: serif">{{ $honorStudent->student->user->name ?? 'Student' }}</h2>
        <p class="text-gray-600 text-lg mb-2">has achieved outstanding academic performance</p>
        <p class="text-gray-600 text-lg mb-6">with a GPA of <span class="font-bold text-blue-600">{{ $honorStudent->gpa }}%</span> and ranked <span class="font-bold text-yellow-600">#{{ $honorStudent->rank }}</span></p>
        <div class="bg-gray-50 rounded-xl p-4 inline-block mb-6">
            <p class="text-sm text-gray-500">School: <strong>{{ $honorStudent->school->name ?? 'School' }}</strong></p>
            <p class="text-sm text-gray-500">Class: <strong>{{ $honorStudent->class->name ?? 'Class' }}</strong></p>
            <p class="text-sm text-gray-500">Academic Year: <strong>{{ $honorStudent->academicYear->name ?? '' }}</strong></p>
        </div>
        <div class="mt-6 flex justify-between px-12">
            <div class="text-center"><div class="w-32 border-t-2 border-gray-400 mx-auto mb-2"></div><p class="text-xs text-gray-500">Principal</p></div>
            <div class="text-center"><p class="text-sm text-gray-500">{{ $certificate->certificate_number }}</p><p class="text-xs text-gray-500">{{ $certificate->issue_date->format('M d, Y') }}</p></div>
            <div class="text-center"><div class="w-32 border-t-2 border-gray-400 mx-auto mb-2"></div><p class="text-xs text-gray-500">School Stamp</p></div>
        </div>
    </div>
</div>
<div class="max-w-3xl mx-auto mt-4 text-center">
    <button onclick="window.print()" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium print:hidden"><i class="fas fa-print mr-2"></i>Print Certificate</button>
    <a href="{{ route('honor.index') }}" class="px-6 py-2 border rounded-xl text-gray-600 ml-2 print:hidden">Back</a>
</div>
</body>
</html>
