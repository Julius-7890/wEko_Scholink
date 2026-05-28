<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Report Card</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            margin-bottom: 20px;
            padding-bottom: 20px;
        }

        .school-name {
            font-size: 20px;
            font-weight: bold;
        }

        .student-info {
            margin: 20px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f5f5f5;
        }

        .grade {
            text-align: center;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="school-name">{{ $school->name }}</div>
        <div>{{ $academicYear?->name ?? 'Academic Year' }}</div>
    </div>

    <h2>Student Report Card</h2>

    <div class="student-info">
        <div><strong>Student Name:</strong> {{ $student->first_name }} {{ $student->last_name }}</div>
        <div><strong>Student ID:</strong> {{ $student->student_id }}</div>
        <div><strong>Class:</strong> {{ $student->schoolClass?->name }} {{ $student->schoolClass?->section }}</div>
        <div><strong>Generated:</strong> {{ $generatedAt->format('d/m/Y') }}</div>
    </div>

    <table>
        <tr>
            <th>Subject</th>
            <th>Exam</th>
            <th class="grade">Marks</th>
            <th class="grade">Grade</th>
        </tr>
        @forelse($results as $result)
        <tr>
            <td>{{ $result->exam->subject->name }}</td>
            <td>{{ $result->exam->name }}</td>
            <td class="grade">{{ $result->marks_obtained }}</td>
            <td class="grade">{{ $result->grade ?? 'N/A' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4" style="text-align: center;">No results available</td>
        </tr>
        @endforelse
    </table>

    <div class="footer">
        <p>This is an official report card from {{ $school->name }}</p>
        <p>Generated on {{ $generatedAt->format('d/m/Y H:i') }}</p>
    </div>
</body>

</html>