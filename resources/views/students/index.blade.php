@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
    @include('partials.message')

    <x-alert-card type="info">
        Welcome to the new dashboard! Bootstrap and Vite are now active.
    </x-alert-card>

    <div class="card shadow-sm border-0 mt-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Senior High School Student List</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Strand</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    <tr class="{{ isset($student['active']) && !$student['active'] ? 'table-secondary text-muted' : '' }}">
                        <td>{{ $student['id'] ?? 'N/A' }}</td>
                        <td><strong>{{ $student['name'] }}</strong></td>
                        <td><span class="badge bg-info text-dark">{{ $student['strand'] ?? 'STEM' }}</span></td>
                        <td>
                            @if(isset($student['active']) && $student['active'])
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5 pt-4 border-top">
        <div class="d-flex justify-content-center gap-3">
            <form action="{{ url('/students') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-warning fw-bold">POST</button>
            </form>

            <form action="{{ url('/students/1') }}" method="POST">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-primary fw-bold">PUT</button>
            </form>

            <form action="{{ url('/students/1') }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger fw-bold">DELETE</button>
            </form>
        </div>
    </div>
@endsection