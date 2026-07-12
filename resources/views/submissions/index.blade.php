@extends('layouts.app')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">{{ $assignment->course->code }}</p>
            <h1>Bai nop</h1>
            <p class="lede">{{ $assignment->title }}</p>
        </div>
        <a class="btn btn-secondary" href="{{ route('courses.show', $assignment->course) }}">Quay lai</a>
    </section>

    <div class="table-panel">
        <table>
            <thead>
                <tr>
                    <th>Hoc vien</th>
                    <th>Thoi gian nop</th>
                    <th>Trang thai</th>
                    <th>Diem</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($submissions as $submission)
                    <tr>
                        <td>{{ $submission->student->name }}</td>
                        <td>{{ $submission->submitted_at?->format('d/m/Y H:i') }}</td>
                        <td>
                            <span class="badge {{ $submission->status === 'graded' ? 'green' : 'orange' }}">{{ $submission->status === 'graded' ? 'Da cham' : 'Cho cham' }}</span>
                        </td>
                        <td>{{ $submission->score !== null ? $submission->score.'/'.$assignment->max_score : '-' }}</td>
                        <td><a class="btn btn-secondary" href="{{ route('submissions.grade.edit', $submission) }}">Cham diem</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Chua co bai nop.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $submissions->links() }}
    </div>
@endsection
