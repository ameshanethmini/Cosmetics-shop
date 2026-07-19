@extends('admin.layouts.app')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" id="productForm">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label>Product Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Display order (Number)</label>
                        <input type="number" name="sort_order" min="0" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $product->sort_order ?? 0) }}" placeholder="0 = last. Lower number shows first on shop page.">
                        @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small class="text-muted">Shop page එකේ පෙන්වන අනුපිටපත: අඩු අංකය මුලින් පෙන්වයි.</small>
                    </div>
                    <div class="form-group">
                        <label>Product type</label>
                        <div>
                            <label class="mr-3"><input type="radio" name="product_type" value="single" {{ old('product_type', $product->product_type ?? 'single') === 'single' ? 'checked' : '' }}> Single product</label>
                            <label><input type="radio" name="product_type" value="variable" {{ old('product_type', $product->product_type ?? 'single') === 'variable' ? 'checked' : '' }}> Variable product</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description', $product->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div id="singleFields">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Price (Rs) <span class="text-danger">*</span></label>
                                <input type="number" name="price" step="0.01" min="0" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}" id="inputPrice">
                                @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Category</label>
                                <select name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                                    <option value="">— None —</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Brand</label>
                                <select name="brand_id" class="form-control @error('brand_id') is-invalid @enderror">
                                    <option value="">— None —</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                    @endforeach
                                </select>
                                @error('brand_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Stock</label>
                                <input type="number" name="stock" min="0" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $product->stock) }}" id="inputStock">
                                @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>SKU</label>
                                <input type="text" name="sku" class="form-control @error('sku') is-invalid @enderror" value="{{ old('sku', $product->sku) }}">
                                @error('sku') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Barcode</label>
                                <input type="text" name="barcode" class="form-control @error('barcode') is-invalid @enderror" value="{{ old('barcode', $product->barcode) }}" placeholder="e.g. 8901234567890">
                                @error('barcode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div id="variableSection" style="display: {{ ($product->product_type ?? 'single') === 'variable' ? 'block' : 'none' }};">
                        <div class="card bg-light mb-3">
                            <div class="card-body">
                                <h6 class="font-weight-bold">Product attributes</h6>
                                <p class="small text-muted mb-2">Select from dropdown → Click <strong>Add attribute</strong> (or use existing below) → Check terms → <strong>Regenerate variations</strong> if you change them.</p>
                                <div id="selectedAttributes">
                                    @php $productTermIds = $product->attributeTerms->pluck('id')->toArray(); @endphp
                                    @foreach($product->attributeTerms->groupBy('attribute_id') as $attrId => $terms)
                                        @php $attr = $terms->first()->attribute; @endphp
                                        <div class="mb-2" data-attr-id="{{ $attr->id }}"><strong>{{ $attr->name }}</strong>:
                                            @foreach($attr->terms as $t)
                                                <label class="mr-2"><input type="checkbox" class="attr-term-cb" value="{{ $t->id }}" {{ in_array($t->id, $productTermIds) ? 'checked' : '' }}> {{ $t->name }}</label>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                                <div class="form-inline mb-2">
                                    <select id="attrSelect" class="form-control mr-2">
                                        <option value="">— Select attribute —</option>
                                        @foreach($attributes as $attr)
                                            <option value="{{ $attr->id }}" data-name="{{ $attr->name }}">{{ $attr->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="addAttrBtn">Add attribute</button>
                                </div>
                                <input type="hidden" name="attribute_term_ids" id="attributeTermIds" value="{{ $product->attributeTerms->pluck('id')->join(',') }}">
                                <button type="button" class="btn btn-sm btn-primary" id="generateVariationsBtn">Regenerate variations</button>
                            </div>
                        </div>
                        <div id="variationsTableWrap" style="display: {{ $product->variations->isNotEmpty() ? 'block' : 'none' }};">
                            <h6 class="font-weight-bold mb-2">Variations</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm" id="variationsTable">
                                    <thead>
                                        <tr>
                                            <th>Attributes</th>
                                            <th>Price (Rs) *</th>
                                            <th>Stock</th>
                                            <th>SKU</th>
                                            <th>Barcode</th>
                                            <th>Image</th>
                                        </tr>
                                    </thead>
                                    <tbody id="variationsTbody">
                                        @foreach($product->variations as $var)
                                        <tr>
                                            <td>{{ $var->attributeTerms->map(fn($t) => $t->attribute->name . ': ' . $t->name)->join(', ') }}</td>
                                            <td><input type="number" step="0.01" min="0" name="variations[{{ $var->id }}][price]" class="form-control form-control-sm" value="{{ $var->price }}" required></td>
                                            <td><input type="number" min="0" name="variations[{{ $var->id }}][stock]" class="form-control form-control-sm" value="{{ $var->stock }}"></td>
                                            <td><input type="text" name="variations[{{ $var->id }}][sku]" class="form-control form-control-sm" value="{{ $var->sku }}"></td>
                                            <td><input type="text" name="variations[{{ $var->id }}][barcode]" class="form-control form-control-sm" value="{{ $var->barcode }}"></td>
                                            <td>
                                                @if($var->image)
                                                    <img src="{{ asset($var->image) }}" alt="" class="rounded border mb-1" style="max-width:50px;max-height:50px;object-fit:contain;">
                                                @endif
                                                <input type="file" name="variations[{{ $var->id }}][image]" class="form-control-file form-control-sm" accept="image/*" style="max-width:120px;">
                                            </td>
                                            <input type="hidden" name="variations[{{ $var->id }}][id]" value="{{ $var->id }}">
                                            @foreach($var->attributeTerms as $t)
                                                <input type="hidden" name="variations[{{ $var->id }}][attribute_term_ids][]" value="{{ $t->id }}">
                                            @endforeach
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-3">
                        <div class="custom-control custom-checkbox mb-1">
                            <input type="checkbox" name="is_active" value="1" class="custom-control-input" id="is_active" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_active">Active (visible in store)</label>
                        </div>
                        <div class="custom-control custom-checkbox mb-1">
                            <input type="checkbox" name="is_deal_of_the_day" value="1" class="custom-control-input" id="is_deal_of_the_day" {{ old('is_deal_of_the_day', $product->is_deal_of_the_day ?? false) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_deal_of_the_day">Deal of the day (show in homepage Deals section)</label>
                        </div>
                        <div class="custom-control custom-checkbox mb-1">
                            <input type="checkbox" name="free_shipping" value="1" class="custom-control-input" id="free_shipping" {{ old('free_shipping', $product->free_shipping) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="free_shipping">Free shipping</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" name="follow_shipping_rules" value="1" class="custom-control-input" id="follow_shipping_rules" {{ old('follow_shipping_rules', $product->follow_shipping_rules) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="follow_shipping_rules">Follow shipping rules</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Main product image</label>
                        <div id="existingMainImage" class="mb-2">
                            @php $primaryImg = $product->images->where('is_primary', true)->first() ?? $product->images->first(); @endphp
                            @if($primaryImg)
                                <div class="position-relative d-inline-block existing-img-wrap" data-image-id="{{ $primaryImg->id }}">
                                    <img src="{{ asset($primaryImg->path) }}" alt="" class="rounded border" style="max-width: 200px; max-height: 180px; object-fit: contain;">
                                    <button type="button" class="position-absolute btn btn-sm btn-danger remove-existing-img" style="top: 4px; right: 4px; cursor: pointer; z-index: 2;" title="Remove this image">×</button>
                                    <input type="checkbox" name="remove_image_ids[]" value="{{ $primaryImg->id }}" class="d-none remove-img-cb" id="rm-main-{{ $primaryImg->id }}">
                                </div>
                            @elseif($product->image)
                                <div class="position-relative d-inline-block existing-img-wrap">
                                    <img src="{{ asset($product->image) }}" alt="" class="rounded border" style="max-width: 200px; max-height: 180px; object-fit: contain;">
                                    <p class="small text-muted mt-1">Upload a new file below to replace.</p>
                                </div>
                            @endif
                        </div>
                        <input type="file" name="image" id="mainImageInput" class="form-control-file" accept="image/*">
                        <div id="mainImagePreview" class="mt-2 position-relative d-inline-block" style="display: none;">
                            <img src="" alt="" class="rounded border" style="max-width: 200px; max-height: 180px; object-fit: contain;" id="mainImageImg">
                            <button type="button" class="btn btn-sm btn-danger position-absolute" style="top: 4px; right: 4px;" id="mainImageRemove">×</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Product gallery</label>
                        <div id="existingGallery" class="d-flex flex-wrap mb-2">
                            @foreach($product->images->where('is_primary', false)->sortBy('sort_order') as $img)
                                <div class="position-relative mr-2 mb-2 existing-img-wrap" data-image-id="{{ $img->id }}">
                                    <img src="{{ asset($img->path) }}" alt="" class="rounded border" style="width: 80px; height: 80px; object-fit: cover;">
                                    <button type="button" class="position-absolute btn btn-sm btn-danger remove-existing-img" style="top: 2px; right: 2px; cursor: pointer; padding: 0 4px; z-index: 2;" title="Remove from gallery">×</button>
                                    <input type="checkbox" name="remove_image_ids[]" value="{{ $img->id }}" class="d-none remove-img-cb" id="rm-gal-{{ $img->id }}">
                                </div>
                            @endforeach
                        </div>
                        <input type="file" name="gallery[]" id="galleryInput" class="form-control-file" accept="image/*" multiple>
                        <div id="galleryPreviews" class="d-flex flex-wrap gap-2 mt-2"></div>
                    </div>
                </div>
            </div>
            <hr>
            <button type="submit" class="btn btn-primary">Update Product</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

@push('scripts')
<script>
(function() {
    // Existing image remove: click × → check checkbox and grey out so it will be removed on save
    document.querySelectorAll('.remove-existing-img').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var wrap = this.closest('.existing-img-wrap');
            var cb = wrap ? wrap.querySelector('.remove-img-cb') : null;
            if (!wrap || !cb) return;
            if (cb.checked) {
                cb.checked = false;
                wrap.classList.remove('opacity-50');
                wrap.style.opacity = '';
            } else {
                cb.checked = true;
                wrap.classList.add('opacity-50');
                wrap.style.opacity = '0.6';
            }
        });
    });

    var productType = document.querySelectorAll('input[name="product_type"]');
    var singleFields = document.getElementById('singleFields');
    var variableSection = document.getElementById('variableSection');
    var inputPrice = document.getElementById('inputPrice');

    function toggleType() {
        var v = document.querySelector('input[name="product_type"]:checked').value;
        singleFields.style.display = v === 'single' ? 'block' : 'none';
        variableSection.style.display = v === 'variable' ? 'block' : 'none';
        inputPrice.required = v === 'single';
        inputPrice.disabled = v !== 'single';
    }
    productType.forEach(function(r) { r.addEventListener('change', toggleType); });
    toggleType();

    var mainInput = document.getElementById('mainImageInput');
    var mainPreview = document.getElementById('mainImagePreview');
    var mainImg = document.getElementById('mainImageImg');
    document.getElementById('mainImageRemove').addEventListener('click', function() {
        mainInput.value = ''; mainImg.src = ''; mainPreview.style.display = 'none';
    });
    mainInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            var r = new FileReader();
            r.onload = function() { mainImg.src = r.result; mainPreview.style.display = 'inline-block'; };
            r.readAsDataURL(this.files[0]);
        }
    });

    var galleryInput = document.getElementById('galleryInput');
    var galleryPreviews = document.getElementById('galleryPreviews');
    var galleryFiles = [];
    function renderGalleryPreviews() {
        galleryPreviews.innerHTML = '';
        galleryFiles.forEach(function(file, i) {
            var wrap = document.createElement('div');
            wrap.className = 'position-relative d-inline-block';
            var img = document.createElement('img');
            img.className = 'rounded border';
            img.style.cssText = 'width: 80px; height: 80px; object-fit: cover;';
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-sm btn-danger position-absolute';
            btn.style.cssText = 'top: 2px; right: 2px; padding: 0 4px;';
            btn.textContent = '×';
            (function(idx) { btn.addEventListener('click', function() { galleryFiles.splice(idx, 1); syncGalleryInput(); renderGalleryPreviews(); }); })(i);
            var fr = new FileReader();
            fr.onload = function() { img.src = fr.result; };
            fr.readAsDataURL(file);
            wrap.appendChild(img); wrap.appendChild(btn);
            galleryPreviews.appendChild(wrap);
        });
    }
    function syncGalleryInput() {
        var dt = new DataTransfer();
        galleryFiles.forEach(function(f) { dt.items.add(f); });
        galleryInput.files = dt.files;
    }
    galleryInput.addEventListener('change', function() {
        for (var i = 0; i < this.files.length; i++) galleryFiles.push(this.files[i]);
        syncGalleryInput();
        renderGalleryPreviews();
    });

    var attributesData = @json($attributes->keyBy('id'));
    var selectedAttributesDiv = document.getElementById('selectedAttributes');
    var attributeTermIdsInput = document.getElementById('attributeTermIds');
    var termIdsByAttr = {};
    document.getElementById('addAttrBtn').addEventListener('click', function() {
        var attrId = (document.getElementById('attrSelect').value || '').trim();
        if (!attrId) {
            alert('Please select an attribute from the dropdown first. If the list is empty, go to Admin → Attributes and create attributes (e.g. Color, Size) with their terms.');
            return;
        }
        var attr = attributesData[attrId] || attributesData[parseInt(attrId, 10)];
        if (!attr) {
            alert('Attribute not found. Please refresh the page and try again.');
            return;
        }
        if (selectedAttributesDiv.querySelector('[data-attr-id="' + attrId + '"]')) {
            alert('This attribute is already added. Select a different one.');
            return;
        }
        var terms = attr.terms || [];
        if (terms.length === 0) {
            alert('This attribute has no terms. Add terms in Admin → Attributes (edit this attribute).');
            return;
        }
        var html = '<div class="mb-2" data-attr-id="' + attrId + '"><strong>' + attr.name + '</strong>: ';
        terms.forEach(function(t) {
            html += '<label class="mr-2"><input type="checkbox" class="attr-term-cb" value="' + t.id + '"> ' + t.name + '</label>';
        });
        html += '</div>';
        selectedAttributesDiv.insertAdjacentHTML('beforeend', html);
        selectedAttributesDiv.querySelectorAll('.attr-term-cb').forEach(function(cb) {
            cb.addEventListener('change', function() {
                var ids = [];
                selectedAttributesDiv.querySelectorAll('.attr-term-cb:checked').forEach(function(c) { ids.push(c.value); });
                attributeTermIdsInput.value = ids.join(',');
            });
        });
    });
    selectedAttributesDiv.querySelectorAll('.attr-term-cb').forEach(function(cb) {
        cb.addEventListener('change', function() {
            var ids = [];
            selectedAttributesDiv.querySelectorAll('.attr-term-cb:checked').forEach(function(c) { ids.push(c.value); });
            attributeTermIdsInput.value = ids.join(',');
        });
    });

    function cartesianProduct(arr) {
        if (arr.length === 0) return [[]];
        if (arr.length === 1) return arr[0].map(function(x) { return [x]; });
        var rest = cartesianProduct(arr.slice(1));
        return arr[0].reduce(function(acc, x) {
            return acc.concat(rest.map(function(r) { return [x].concat(r); }));
        }, []);
    }
    var termIdToName = {};
    @foreach($attributes as $attr)
        @foreach($attr->terms as $t)
            termIdToName[{{ $t->id }}] = '{{ addslashes($attr->name) }}: {{ addslashes($t->name) }}';
        @endforeach
    @endforeach
    document.getElementById('generateVariationsBtn').addEventListener('click', function() {
        var attrs = selectedAttributesDiv.querySelectorAll('[data-attr-id]');
        var termGroups = [];
        attrs.forEach(function(div) {
            var checked = div.querySelectorAll('.attr-term-cb:checked');
            var ids = [];
            checked.forEach(function(cb) { ids.push(parseInt(cb.value, 10)); });
            if (ids.length) {
                termGroups.push(ids.map(function(id) {
                    var label = (typeof termIdToName[id] !== 'undefined') ? termIdToName[id] : (termIdToName[String(id)] || 'Term ' + id);
                    return { id: id, label: label };
                }));
            }
        });
        if (termGroups.length === 0) {
            if (attrs.length === 0) {
                alert('Add an attribute: select from dropdown and click "Add attribute", then check terms and click "Regenerate variations".');
            } else {
                alert('Check at least one term for each attribute, then click "Regenerate variations".');
            }
            return;
        }
        var combinations = cartesianProduct(termGroups);
        var tbody = document.getElementById('variationsTbody');
        tbody.innerHTML = '';
        combinations.forEach(function(combo, idx) {
            var labels = combo.map(function(c) { return c.label; }).join(', ');
            var termIds = combo.map(function(c) { return c.id; });
            var tr = document.createElement('tr');
            tr.innerHTML = '<td>' + labels + '</td><td><input type="number" step="0.01" min="0" name="variations[' + idx + '][price]" class="form-control form-control-sm" required></td><td><input type="number" min="0" name="variations[' + idx + '][stock]" class="form-control form-control-sm" value="0"></td><td><input type="text" name="variations[' + idx + '][sku]" class="form-control form-control-sm"></td><td><input type="text" name="variations[' + idx + '][barcode]" class="form-control form-control-sm"></td><td><input type="file" name="variations[' + idx + '][image]" class="form-control-file form-control-sm" accept="image/*" style="max-width:120px;"></td>';
            termIds.forEach(function(tid) {
                var h = document.createElement('input');
                h.type = 'hidden';
                h.name = 'variations[' + idx + '][attribute_term_ids][]';
                h.value = tid;
                tr.appendChild(h);
            });
            tbody.appendChild(tr);
        });
        document.getElementById('variationsTableWrap').style.display = 'block';
    });
})();
</script>
@endpush
@endsection
