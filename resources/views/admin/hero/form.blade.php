<div class="mb-3">
    <label for="subtitle" class="form-label">Subtitle</label>
    <input type="text" name="subtitle" id="subtitle" class="form-control"
        value="{{ old('subtitle', $hero->subtitle ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="title" class="form-label">Title</label>
    <input type="text" name="title" id="title" class="form-control"
        value="{{ old('title', $hero->title ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea name="description" id="description" rows="4" class="form-control" required>{{ old('description', $hero->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label for="button_1_text" class="form-label">Button 1 Text</label>
    <input type="text" name="button_1_text" class="form-control" value="{{ old('button_1_text', $hero->button_1_text ?? '') }}">
</div>

<div class="mb-3">
    <label for="button_1_link" class="form-label">Button 1 Link</label>
    <input type="text" name="button_1_link" class="form-control" value="{{ old('button_1_link', $hero->button_1_link ?? '') }}">
</div>

<div class="mb-3">
    <label for="button_2_text" class="form-label">Button 2 Text</label>
    <input type="text" name="button_2_text" class="form-control" value="{{ old('button_2_text', $hero->button_2_text ?? '') }}">
</div>

<div class="mb-3">
    <label for="button_2_link" class="form-label">Button 2 Link</label>
    <input type="text" name="button_2_link" class="form-control" value="{{ old('button_2_link', $hero->button_2_link ?? '') }}">
</div>
<div class="mb-3">
    <label for="image" class="form-label">Image</label>
    <input type="file" name="image" id="image" class="form-control">
    @if(isset($hero) && $hero->image)
        <div class="mt-2">
            <img src="{{ asset('storage/' . $hero->image) }}" width="200" alt="Current Image">
        </div>
    @endif
</div>
