@extends('admin.layouts.app')

@section('title', 'Attributes')
@section('page-title', 'Attributes (for variable products)')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h6 class="font-weight-bold mb-3">Add attribute</h6>
        <form action="{{ route('admin.attributes.store') }}" method="POST" class="form-inline flex-wrap align-items-end">
            @csrf
            <div class="form-group mr-2 mb-2">
                <label class="mr-1">Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Color" required>
            </div>
            <div class="form-group mr-2 mb-2">
                <label class="mr-1">Terms (comma or space separated)</label>
                <input type="text" name="terms" class="form-control" placeholder="e.g. Red, Blue, Green" style="min-width: 200px;">
            </div>
            <button type="submit" class="btn btn-primary mb-2">Add</button>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead>
                <tr>
                    <th>Attribute</th>
                    <th>Terms</th>
                    <th width="120">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attributes as $attr)
                <tr>
                    <td>{{ $attr->name }}</td>
                    <td>
                        @if($attr->terms->isEmpty())
                            <span class="text-muted">—</span>
                        @else
                            {{ $attr->terms->pluck('name')->join(', ') }}
                        @endif
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-toggle="modal" data-target="#editAttr{{ $attr->id }}">Edit</button>
                        <form action="{{ route('admin.attributes.destroy', $attr) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this attribute?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                <div class="modal fade" id="editAttr{{ $attr->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('admin.attributes.update', $attr) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit {{ $attr->name }}</h5>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" name="name" class="form-control" value="{{ $attr->name }}" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Terms (comma or space separated)</label>
                                        <input type="text" name="terms" class="form-control" value="{{ $attr->terms->pluck('name')->join(', ') }}">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="3" class="text-muted">No attributes yet. Add one above to use in variable products.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection
