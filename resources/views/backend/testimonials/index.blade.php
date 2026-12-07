@extends('layouts.backend.app')

@section('title', 'Testimonials')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Testimonials</h4>
    @can('create-testimonials')
        <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Add Testimonial</a>
    @endcan
</div>

<div class="stat-card">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Stars</th>
                    <th>Description</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($testimonials as $testimonial)
                    <tr>
                        <td>
                            @if($testimonial->image_url)
                                <img src="{{ $testimonial->image_url }}" alt="" class="rounded-circle border" style="width:48px; height:48px; object-fit:cover;">
                            @else
                                <span class="text-muted small">No image</span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $testimonial->name }}</td>
                        <td class="text-warning text-nowrap">{{ str_repeat('★', $testimonial->rating) }}</td>
                        <td class="small text-muted">{{ \Illuminate\Support\Str::limit($testimonial->description, 120) }}</td>
                        <td class="text-center">
                            <span class="badge bg-{{ $testimonial->is_active ? 'success' : 'secondary' }}">{{ $testimonial->is_active ? 'Showing' : 'Hidden' }}</span>
                        </td>
                        <td class="text-center text-nowrap">
                            @can('edit-testimonials')
                                <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="btn btn-sm btn-warning" aria-label="Edit {{ $testimonial->name }}"><i class="bi bi-pencil"></i></a>
                            @endcan
                            @can('delete-testimonials')
                                <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this testimonial?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" aria-label="Delete {{ $testimonial->name }}"><i class="bi bi-trash"></i></button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No testimonials yet. The homepage section stays hidden until you add one.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $testimonials->links() }}
</div>
@endsection
