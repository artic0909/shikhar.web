@extends('admin.layouts.app')

@section('title', ($collection->exists ? 'Edit Collection' : 'Add Collection') . ' | Tibet Admin')

@section('content')
    <div class="page-head">
        <div><h1>{{ $collection->exists ? 'Edit Collection: ' . $collection->title : 'Add Collection' }}</h1></div>
        <div class="head-actions"><a href="{{ route('admin.collections.index') }}" class="btn-sm-metis">&larr; Back</a></div>
    </div>

    <form method="POST" action="{{ $collection->exists ? route('admin.collections.update', $collection) : route('admin.collections.store') }}" class="metis-card">
        @csrf
        @if($collection->exists) @method('PUT') @endif
        <div class="form-grid">
            <div class="form-field">
                <label>Group Type *</label>
                <select name="group_type" class="form-control-metis">
                    <option value="private" @selected(old('group_type', $collection->group_type) === 'private')>Private Tours</option>
                    <option value="group" @selected(old('group_type', $collection->group_type) === 'group')>Group Tours</option>
                </select>
            </div>
            <div class="form-field">
                <label>Title *</label>
                <input type="text" name="title" value="{{ old('title', $collection->title) }}" class="form-control-metis" required>
            </div>
            <div class="form-field">
                <label>Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $collection->slug) }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $collection->sort_order ?? 0) }}" class="form-control-metis">
            </div>
            <div class="form-field full">
                <label>Intro Description</label>
                <textarea name="intro" rows="3" class="form-control-metis tt-rich-editor">{{ old('intro', $collection->intro) }}</textarea>
            </div>
            <div class="form-field full">
                <label>Assign Tours to this Collection</label>
                @php $selectedTours = old('tours', $collection->tours->pluck('id')->all()); @endphp
                <div style="max-height: 260px; overflow-y: auto; border: 1px solid #e5e7eb; padding: 12px; border-radius: 8px; display: grid; grid-template-columns: repeat(2, 1fr); gap: 6px;">
                    @foreach($tours as $tour)
                        <label style="font-weight: 400; display: flex; align-items: center; gap: 6px; margin: 0;">
                            <input type="checkbox" name="tours[]" value="{{ $tour->id }}" @checked(in_array($tour->id, $selectedTours))>
                            <span><strong>{{ $tour->code }}</strong> {{ $tour->short_title }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="form-field">
                <label style="display: flex; align-items: center; gap: 8px; margin: 0;">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $collection->is_active))> Active
                </label>
            </div>
        </div>
        <button type="submit" class="btn-primary-metis">Save Collection</button>
    </form>
@endsection
