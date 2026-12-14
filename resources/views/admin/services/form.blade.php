<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label class="form-label">Nama layanan</label>
        <input name="name" class="form-control" value="{{ old('name', $service->name ?? '') }}" required maxlength="120">
    </div>
    <div class="col-md-3">
        <label class="form-label">Kategori</label>
        <select name="category" class="form-select">
            @foreach($categories ?? array_keys(\App\Models\Service::CATEGORIES) as $categoryName)
                <option value="{{ $categoryName }}" @selected(old('category', $service->category ?? 'Cleaning Kamar') === $categoryName)>
                    {{ $categoryName }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="1" @selected(old('status', $service->status ?? true))>Aktif</option>
            <option value="0" @selected((string) old('status', $service->status ?? true) === '0')>Nonaktif</option>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" rows="3" class="form-control" required>{{ old('description', $service->description ?? '') }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-label">Pekerjaan yang termasuk <span class="text-muted small">(opsional, 1 item per baris)</span></label>
        <textarea name="includes_text" rows="3" class="form-control" placeholder="Menyapu dan mengepel lantai&#10;Mengelap meja belajar">{{ old('includes_text', isset($service) && is_array($service->includes) ? implode("\n", $service->includes) : '') }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" min="0" step="1000" name="price" class="form-control" value="{{ old('price', $service->price ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Durasi (menit)</label>
        <input type="number" min="1" name="duration" class="form-control" value="{{ old('duration', $service->duration ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Upload Gambar <span class="text-muted small">(opsional)</span></label>
        <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp,image/svg+xml">
        <div class="form-text">JPG, PNG, WebP, atau SVG maksimal 2 MB.</div>
    </div>
</div>
