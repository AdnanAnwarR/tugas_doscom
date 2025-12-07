<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Assignment</th>
                <th>Classroom</th>
                <th>Deadline</th>
                <th>Total Students</th>
                <th>Submitted</th>
                <th>Late</th>
                <th>Submission Rate</th>
                <th>On-Time Rate</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $row)
                <tr>
                    <td>{{ $row['assignment']->title }}</td>
                    <td>{{ $row['assignment']->classroom->name }}</td>
                    <td>{{ $row['assignment']->deadline->format('Y-m-d H:i') }}</td>
                    <td>{{ $row['total_students'] }}</td>
                    <td>{{ $row['submitted_count'] }}</td>
                    <td>{{ $row['late_count'] }}</td>
                    <td>{{ number_format($row['submission_rate'], 2) }}%</td>
                    <td>{{ number_format($row['on_time_rate'], 2) }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No data available</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
