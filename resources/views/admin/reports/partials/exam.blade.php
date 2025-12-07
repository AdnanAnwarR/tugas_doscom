<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Exam</th>
                <th>Classroom</th>
                <th>Deadline</th>
                <th>Total Students</th>
                <th>Attempts</th>
                <th>Completion Rate</th>
                <th>Avg Score</th>
                <th>Highest</th>
                <th>Lowest</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $row)
                <tr>
                    <td>{{ $row['exam']->title }}</td>
                    <td>{{ $row['exam']->classroom->name }}</td>
                    <td>{{ $row['exam']->deadline->format('Y-m-d H:i') }}</td>
                    <td>{{ $row['total_students'] }}</td>
                    <td>{{ $row['attempt_count'] }}</td>
                    <td>{{ number_format($row['completion_rate'], 2) }}%</td>
                    <td>{{ number_format($row['average_score'], 2) }}</td>
                    <td>{{ number_format($row['highest_score'], 2) }}</td>
                    <td>{{ number_format($row['lowest_score'], 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">No data available</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
