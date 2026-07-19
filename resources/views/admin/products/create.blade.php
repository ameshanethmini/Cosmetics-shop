@extends('admin.layouts.app')

@section('title', 'Add Product')
@section('page-title', 'Add Product')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
            @csrf
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label>Product Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Display order (Number)</label>
                        <input type="number" name="sort_order" min="0" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', 0) }}" placeholder="0 = last. Lower number shows first on shop page.">
                        @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small class="text-muted">Shop page එකේ පෙන්වන අනුපිටපත: අඩු අංකය මුලින් පෙන්වයි.</small>
                    </div>
                    <div class="form-group">
                        <label>Product type</label>
                        <div>
                            <label class="mr-3"><input type="radio" name="product_type" value="single" {{ old('product_type', 'single') === 'single' ? 'checked' : '' }}> Single product</label>
                            <label><input type="radio" name="product_type" value="variable" {{ old('product_type') === 'variable' ? 'checked' : '' }}> Variable product (attributes & variations)</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div id="singleFields">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Price (Rs) <span class="text-danger">*</span></label>
                                <input type="number" name="price" step="0.01" min="0" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" id="inputPrice">
                                @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Category</label>
                                <select name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                                    <option value="">— None —</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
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
                                        <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                    @endforeach
                                </select>
                                @error('brand_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Stock</label>
                                <input type="number" name="stock" min="0" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', 0) }}" id="inputStock">
                                @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>SKU</label>
                                <input type="text" name="sku" class="form-control @error('sku') is-invalid @enderror" value="{{ old('sku') }}">
                                @error('sku') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Barcode</label>
                                <input type="text" name="barcode" class="form-control @error('barcode') is-invalid @enderror" value="{{ old('barcode') }}" placeholder="e.g. 8901234567890">
                                @error('barcode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div id="variableSection" style="display: none;">
                        <div class="card bg-light mb-3">
                            <div class="card-body">
                                <h6 class="font-weight-bold">Product attributes</h6>
                                <p class="small text-muted mb-2">Select an attribute from the dropdown (it adds automatically), check the terms you want, then click <strong>Generate variations</strong>. Add more attributes the same way if needed.</p>
                                <div id="selectedAttributes" class="mb-3"></div>
                                <div class="form-inline mb-2">
                                    <select id="attrSelect" class="form-control mr-2" style="min-width: 180px;">
                                        <option value="">— Select attribute —</option>
                                        @foreach($attributes as $attr)
                                            <option value="{{ $attr->id }}" data-name="{{ $attr->name }}">{{ $attr->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="addAttrBtn">Add attribute</button>
                                </div>
                                @if($attributes->isEmpty())
                                    <p class="small text-warning mb-0">No attributes yet. Go to <a href="{{ route('admin.attributes.index') }}">Attributes</a> and create some (e.g. Color with terms Red, Blue; Size with S, M, L).</p>
                                @endif
                                <div id="attrTermsWrap" class="mb-2" style="display: none;"></div>
                                <input type="hidden" name="attribute_term_ids" id="attributeTermIds" value="">
                                <button type="button" class="btn btn-sm btn-primary" id="generateVariationsBtn">Generate variations</button>
                            </div>
                        </div>
                        <div id="variationsTableWrap" style="display: none;">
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
                                    <tbody id="variationsTbody"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-3">
                        <div class="custom-control custom-checkbox mb-1">
                            <input type="checkbox" name="is_active" value="1" class="custom-control-input" id="is_active" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_active">Active (visible in store)</label>
                        </div>
                        <div class="custom-control custom-checkbox mb-1">
                            <input type="checkbox" name="is_deal_of_the_day" value="1" class="custom-control-input" id="is_deal_of_the_day" {{ old('is_deal_of_the_day') ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_deal_of_the_day">Deal of the day (show in homepage Deals section)</label>
                        </div>
                        <div class="custom-control custom-checkbox mb-1">
                            <input type="checkbox" name="free_shipping" value="1" class="custom-control-input" id="free_shipping" {{ old('free_shipping') ? 'checked' : '' }}>
                            <label class="custom-control-label" for="free_shipping">Free shipping (no shipping charge for this product)</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" name="follow_shipping_rules" value="1" class="custom-control-input" id="follow_shipping_rules" {{ old('follow_shipping_rules', true) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="follow_shipping_rules">Follow shipping rules (district-based shipping applies)</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Main product image</label>
                        <input type="file" name="image" id="mainImageInput" class="form-control-file @error('image') is-invalid @enderror" accept="image/*">
                        @error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        <div id="mainImagePreview" class="mt-2 position-relative d-inline-block" style="display: none;">
                            <img src="" alt="" class="rounded border" style="max-width: 200px; max-height: 180px; object-fit: contain;" id="mainImageImg">
                            <button type="button" class="btn btn-sm btn-danger position-absolute" style="top: 4px; right: 4px;" id="mainImageRemove" title="Remove">&times;</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Product gallery</label>
                        <input type="file" name="gallery[]" id="galleryInput" class="form-control-file" accept="image/*" multiple>
                        <p class="small text-muted mb-2">Add more images. Each will show with a remove button.</p>
                        <div id="galleryPreviews" class="d-flex flex-wrap gap-2"></div>
                    </div>
                </div>
            </div>
            <hr>
            <button type="submit" class="btn btn-primary">Save Product</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

@push('scripts')
<script>
(function() {
    var productType = document.querySelectorAll('input[name="product_type"]');
    var singleFields = document.getElementById('singleFields');
    var variableSection = document.getElementById('variableSection');
    var inputPrice = document.getElementById('inputPrice');
    var inputStock = document.getElementById('inputStock');

    function toggleType() {
        var v = document.querySelector('input[name="product_type"]:checked').value;
        singleFields.style.display = v === 'single' ? 'block' : 'none';
        variableSection.style.display = v === 'variable' ? 'block' : 'none';
        if (v === 'single') {
            inputPrice.required = true;
            inputPrice.removeAttribute('disabled');
        } else {
            inputPrice.required = false;
            inputPrice.setAttribute('disabled', 'disabled');
            if (variableSection.style.display === 'block') {
                setTimeout(function() { variableSection.scrollIntoView({ behavior: 'smooth', block: 'start' }); }, 100);
            }
        }
    }
    productType.forEach(function(r) { r.addEventListener('change', toggleType); });
    toggleType();

    // Main image preview + remove
    var mainInput = document.getElementById('mainImageInput');
    var mainPreview = document.getElementById('mainImagePreview');
    var mainImg = document.getElementById('mainImageImg');
    var mainRemove = document.getElementById('mainImageRemove');
    mainInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            var r = new FileReader();
            r.onload = function() { mainImg.src = r.result; mainPreview.style.display = 'inline-block'; };
            r.readAsDataURL(this.files[0]);
        }
    });
    mainRemove.addEventListener('click', function() {
        mainInput.value = ''; mainImg.src = ''; mainPreview.style.display = 'none';
    });

    // Gallery: show previews with remove (by index)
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
            btn.style.cssText = 'top: 2px; right: 2px; padding: 0 4px; line-height: 1; font-size: 14px;';
            btn.textContent = '×';
            btn.title = 'Remove';
            (function(idx) {
                btn.addEventListener('click', function() {
                    galleryFiles.splice(idx, 1);
                    syncGalleryInput();
                    renderGalleryPreviews();
                });
            })(i);
            var r = new FileReader();
            r.onload = function() { img.src = r.result; };
            r.readAsDataURL(file);
            wrap.appendChild(img);
            wrap.appendChild(btn);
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

    // Variable: attributes & variations
    var attributesData = @json($attributes->keyBy('id'));
    var selectedTermIds = [];
    var attrSelect = document.getElementById('attrSelect');
    var addAttrBtn = document.getElementById('addAttrBtn');
    var attributeTermIdsInput = document.getElementById('attributeTermIds');
    var selectedAttributesDiv = document.getElementById('selectedAttributes');
    var termIdsByAttr = {};

    function addSelectedAttribute() {
        var attrId = (attrSelect && attrSelect.value) ? String(attrSelect.value).trim() : '';
        if (!attrId) return false;
        var attr = attributesData[attrId] || attributesData[parseInt(attrId, 10)];
        if (!attr) {
            alert('Attribute not found. Please refresh the page and try again.');
            return false;
        }
        if (termIdsByAttr[attrId]) return true;
        var terms = attr.terms || [];
        if (terms.length === 0) {
            alert('This attribute has no terms. Add terms in Admin → Attributes (edit this attribute).');
            return false;
        }
        termIdsByAttr[attrId] = [];
        var html = '<div class="mb-2 p-2 border rounded bg-white" data-attr-id="' + attrId + '"><strong>' + attr.name + '</strong>: ';
        terms.forEach(function(t) {
            html += '<label class="mr-2 mb-0"><input type="checkbox" class="attr-term-cb" value="' + t.id + '" data-attr-id="' + attrId + '"> ' + t.name + '</label>';
            termIdsByAttr[attrId].push(t.id);
        });
        html += '</div>';
        selectedAttributesDiv.insertAdjacentHTML('beforeend', html);
        selectedAttributesDiv.querySelectorAll('.attr-term-cb').forEach(function(cb) {
            cb.addEventListener('change', updateAttributeTermIds);
        });
        updateAttributeTermIds();
        var added = selectedAttributesDiv.querySelector('[data-attr-id="' + attrId + '"]');
        if (added) added.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        return true;
    }

    attrSelect.addEventListener('change', function() {
        if (this.value) addSelectedAttribute();
    });

    addAttrBtn.addEventListener('click', function() {
        var attrId = (attrSelect && attrSelect.value) ? String(attrSelect.value).trim() : '';
        if (!attrId) {
            alert('Please select an attribute from the dropdown first. If the list is empty, go to Admin → Attributes and create attributes (e.g. Color, Size) with their terms.');
            return;
        }
        if (termIdsByAttr[attrId]) {
            alert('This attribute is already added. Check the terms below, or select another attribute.');
            return;
        }
        addSelectedAttribute();
    });

    function updateAttributeTermIds() {
        selectedTermIds = [];
        selectedAttributesDiv.querySelectorAll('.attr-term-cb:checked').forEach(function(cb) {
            selectedTermIds.push(parseInt(cb.value, 10));
        });
        attributeTermIdsInput.value = selectedTermIds.join(',');
    }

    function cartesianProduct(arr) {
        if (arr.length === 0) return [[]];
        if (arr.length === 1) return arr[0].map(function(x) { return [x]; });
        var rest = cartesianProduct(arr.slice(1));
        return arr[0].reduce(function(acc, x) {
            return acc.concat(rest.map(function(r) { return [x].concat(r); }));
        }, []);
    }

    var generateBtn = document.getElementById('generateVariationsBtn');
    var variationsTableWrap = document.getElementById('variationsTableWrap');
    var variationsTbody = document.getElementById('variationsTbody');
    var termIdToName = {};
    @foreach($attributes as $attr)
        @foreach($attr->terms as $t)
            termIdToName[{{ $t->id }}] = '{{ addslashes($attr->name) }}: {{ addslashes($t->name) }}';
        @endforeach
    @endforeach

    generateBtn.addEventListener('click', function() {
        if (attrSelect.value && !selectedAttributesDiv.querySelector('[data-attr-id="' + attrSelect.value + '"]')) {
            addSelectedAttribute();
        }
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
                alert('First add an attribute: select one from the dropdown above and click "Add attribute". Then check the terms you want (e.g. Red, Blue) and click "Generate variations" again.');
            } else {
                alert('Check at least one term for each attribute you added (e.g. tick Red and Blue for Color). Then click "Generate variations" again.');
            }
            return;
        }
        var combinations = cartesianProduct(termGroups);
        variationsTbody.innerHTML = '';
        combinations.forEach(function(combo, idx) {
            var labels = combo.map(function(c) { return c.label; }).join(', ');
            var termIds = combo.map(function(c) { return c.id; });
            var tr = document.createElement('tr');
            tr.innerHTML = '<td>' + labels + '</td>' +
                '<td><input type="number" step="0.01" min="0" name="variations[' + idx + '][price]" class="form-control form-control-sm" required></td>' +
                '<td><input type="number" min="0" name="variations[' + idx + '][stock]" class="form-control form-control-sm" value="0"></td>' +
                '<td><input type="text" name="variations[' + idx + '][sku]" class="form-control form-control-sm"></td>' +
                '<td><input type="text" name="variations[' + idx + '][barcode]" class="form-control form-control-sm"></td>' +
                '<td><input type="file" name="variations[' + idx + '][image]" class="form-control-file form-control-sm" accept="image/*" style="max-width:120px;"></td>';
            termIds.forEach(function(tid) {
                var h = document.createElement('input');
                h.type = 'hidden';
                h.name = 'variations[' + idx + '][attribute_term_ids][]';
                h.value = tid;
                tr.appendChild(h);
            });
            variationsTbody.appendChild(tr);
        });
        updateAttributeTermIds();
        variationsTableWrap.style.display = 'block';
    });
})();
</script>
@endpush
@endsection
