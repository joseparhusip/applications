{{-- Ini adalah form partial, digunakan oleh create dan edit --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-group">
    <label for="name">Nama Produk</label>
    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
</div>
<div class="form-group">
    <label for="category_id">Kategori</label>
    <select name="category_id" id="category_id" class="form-control" required>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ isset($product) && $product->category_id == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>
<div class="form-group">
    <label for="description">Deskripsi</label>
    <textarea name="description" id="description" class="form-control" rows="4" required>{{ old('description', $product->description ?? '') }}</textarea>
</div>
<div class="form-group">
    <label for="price">Harga</label>
    <input type="number" name="price" id="price" class="form-control" value="{{ old('price', $product->price ?? '') }}" required>
</div>
<div class="form-group">
    <label for="image">Gambar Produk</label>
    <input type="file" name="image" id="image" class="form-control" {{ empty($isEdit) ? 'required' : '' }}>
    @if(!empty($isEdit) && $product->image)
        <img src="{{ asset('storage/' . $product->image) }}" width="150" class="mt-2">
    @endif
</div>
<button type="submit" class="btn btn-success">{{ empty($isEdit) ? 'Simpan' : 'Update' }}</button>
<a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>