@extends("layouts.default")
@section("content")
    <div class="d-flex align-item-center">
        <div class="container card shadow-sm" style="max-width: 500px; margin-top: 100px; padding: 20px;">
            <div class="fs-3 fw-bold text-center">Add New Task</div>
            <form class="p-3" method="POST" action="{{ route('tasks.add.post') }}">
                @csrf
                <div class="mb-3">
                    <input type="text" name="title" class="form-control">
                </div>
                <div class="mb-3">
                    <input type="datetime-local" name="deadline" class="form-control">
                </div>
                <div class="mb-3">
                    <textarea class="form-control" name="description" rows="3"></textarea>
                </div>
                @if(session()->has("success"))
                    <div class="alert alert-success">
                        {{ session()->get("success") }}
                    </div>
                @endif
                @if(session()->has("error"))
                    <div class="alert alert-danger">
                        {{ session()->get("error") }}
                    </div>
                @endif
                <button type="submit" class="btn btn-success rounded-pill">Submit</button>
            </form>
        </div>
    </div>
@endsection