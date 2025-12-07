<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Classroom</th>
                <th>Teacher</th>
                <th>Students</th>
                <th>Assignments</th>
                <th>Exams</th>
                <th>Avg Grade</th>
                <th>Submission Rate</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $row)
                <tr>
                    <td>{{ $row['classroom']->name }}</td>
                    <td>{{ $row['classroom']->teacher->name }}</td>
                    <td>{{ $row['student_count'] }}</td>
                    <td>{{ $row['assignment_count'] }}</td>
                    <td>{{ $row['exam_count'] }}</td>
                    <td>{{ number_format($row['average_grade'], 2) }}</td>
                    <td>{{ number_format($row['submission_rate'], 2) }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No data available</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
