<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Transcript</title>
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

        .gpa {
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
        <div>Academic Transcript</div>
    </div>

    <div class="student-info">
        <div><strong>Student Name:</strong> {{ $student->first_name }} {{ $student->last_name }}</div>
        <div><strong>Student ID:</strong> {{ $student->student_id }}</div>
        <div><strong>Generated:</strong> {{ $generatedAt->format('d/m/Y') }}</div>
    </div>

    <h3>Academic History</h3>

    <table>
        <tr>
            <th>Academic Year</th>
            <th class="gpa">GPA</th>
            <th>Status</th>
            <th>Promoted To</th>
        </tr>
        @forelse($transcripts as $transcript)
        <tr>
            <td>{{ $transcript->academicYear->name }}</td>
            <td class="gpa">{{ $transcript->gpa ?? 'N/A' }}</td>
            <td>{{ ucfirst($transcript->promotion_status ?? 'Unknown') }}</td>
            <td>{{ $transcript->promotedToClass?->name }} {{ $transcript->promotedToClass?->section ?? 'N/A' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4" style="text-align: center;">No transcript records available</td>
        </tr>
        @endforelse
    </table>

    <div class="footer">
        <p>This is an official academic transcript from {{ $school->name }}</p>
        <p>Generated on {{ $generatedAt->format('d/m/Y H:i') }}</p>
    </div>
</body>

</html>