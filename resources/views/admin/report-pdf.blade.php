
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>Program Feedback Report</title>

    <style>
        @page {
            margin: 30px 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #263238;
            line-height: 1.5;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #243b53;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .header h1 {
            font-size: 20px;
            margin: 0;
            color: #243b53;
        }

        .header p {
            margin: 4px 0 0;
            color: #64748b;
        }

        .program-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .muted {
            color: #64748b;
        }

        .stats {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }

        .stats td {
            width: 50%;
            padding: 12px;
            text-align: center;
            background: #f1f5f9;
            border: 1px solid #dbe3eb;
        }

        .stats strong {
            display: block;
            font-size: 17px;
            color: #243b53;
        }

        .section {
            margin-top: 14px;
        }

        .section h2 {
            font-size: 12px;
            color: #243b53;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 4px;
            margin-bottom: 6px;
        }

        .section p {
            margin: 4px 0;
        }

        ul, ol {
            padding-left: 18px;
            margin: 5px 0;
        }

        li {
            margin-bottom: 3px;
        }

        .footer {
            margin-top: 20px;
            padding-top: 8px;
            border-top: 1px solid #cbd5e1;
            text-align: center;
            font-size: 8px;
            color: #64748b;
        }

        .avoid-break {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>PROGRAM FEEDBACK REPORT</h1>
        <p>AI-Powered Feedback Analysis</p>
    </div>

    <div>
        <div class="program-name">
            {{ $program->name }}
        </div>

        <p class="muted">
            {{ $program->description }}
        </p>

        <p class="muted">
            Report generated:
            {{ $report->created_at->format('d M Y, h:i A') }}
        </p>
    </div>

    <table class="stats">
        <tr>
            <td>
                <strong>{{ $data['total_responses'] ?? 0 }}</strong>
                Total Responses
            </td>

            <td>
                <strong>
                    {{ number_format($data['average_rating'] ?? 0, 1) }}/10
                </strong>
                Average Rating
            </td>
        </tr>
    </table>

    <div class="section avoid-break">
        <h2>1. Executive Summary</h2>
        <p>{{ $data['executive_summary'] ?? 'Not available' }}</p>
    </div>

    <div class="section">
        <h2>2. What Participants Liked</h2>
        <ul>
            @foreach ($data['what_participants_liked'] ?? [] as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
    </div>

    <div class="section">
        <h2>3. What Participants Disliked</h2>
        <ul>
            @foreach ($data['what_participants_disliked'] ?? [] as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
    </div>

    <div class="section">
        <h2>4. Critical Feedback</h2>
        <ul>
            @foreach ($data['critical_feedback'] ?? [] as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
    </div>

    <div class="section">
        <h2>5. Areas for Improvement</h2>
        <ul>
            @foreach ($data['areas_for_improvement'] ?? [] as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
    </div>

    <div class="section">
        <h2>6. Recommendations</h2>
        <ol>
            @foreach ($data['recommendations'] ?? [] as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ol>
    </div>

    <div class="section avoid-break">
        <h2>7. Overall Conclusion</h2>
        <p>{{ $data['overall_conclusion'] ?? 'Not available' }}</p>
    </div>

    <div class="footer">
        Generated using the Feedback Report Generator.
        This report is based on submitted employee feedback.
    </div>

</body>
</html>
