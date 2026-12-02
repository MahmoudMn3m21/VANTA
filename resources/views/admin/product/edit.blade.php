<x-admin.header />
<x-admin.aside />
<x-admin.navbar />

@php $isRtl = app()->getLocale() === 'ar'; @endphp

<main id="main">
    <div class="container">
        <div class="row pt-4">
            <x-admin.page-header :title="__('products.title')">
                <x-slot:under>
                    <x-admin.return-button :href="\App\Support\AdminListReturn::href('products', 'products.list', optional($model)->id)" />
                </x-slot:under>
                @if (optional($model)->id)
                    <x-slot:actions>
                        <a href="{{ url('admin/reviews/' . $model->id) }}" class="admin-btn-secondary">
                            {{ __('products.reviews_button') }}
                        </a>
                    </x-slot:actions>
                @endif
            </x-admin.page-header>

            @if ($errors->any())
                <div class="admin-form-flash is-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="admin-form-page is-wide">
                <div class="admin-form-shell">
                    <form id="prevent" class="admin-form" action="{{ route('products.edit', $model->id ?? null) }}" method="POST" enctype="multipart/form-data" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
                        @csrf
                        <input type="hidden" name="return" value="{{ \App\Support\AdminListReturn::fieldValue('products') }}">

                        <div class="admin-form-section">
                            <div class="admin-form-section-head">
                                <h2 class="admin-form-section-title">{{ __('products.product_details') }}</h2>
                            </div>

                            @if (\Illuminate\Support\Facades\Schema::hasColumn('products', 'sku'))
                                <div class="admin-form-grid is-2">
                                    <div class="admin-field">
                                        <label for="productName" class="form-label">{{ __('products.name') }} <x-admin.required /></label>
                                        <input type="text" placeholder="{{ __('products.name_placeholder') }}"
                                               value="{{ old('name', $model->name ?? '') }}"
                                               class="form-control admin-form-control @error('name') is-invalid @enderror"
                                               id="productName" name="name">
                                        @error('name')
                                            <div class="admin-field-error">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="admin-field">
                                        <label for="productSku" class="form-label">{{ __('products.sku') }} <x-admin.required /></label>
                                        <input type="text" placeholder="{{ __('products.sku_placeholder') }}"
                                               value="{{ old('sku', $model->sku ?? '') }}"
                                               class="form-control admin-form-control @error('sku') is-invalid @enderror"
                                               id="productSku" name="sku" maxlength="32">
                                        @error('sku')
                                            <div class="admin-field-error">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            @else
                                <div class="admin-field">
                                    <label for="productName" class="form-label">{{ __('products.name') }} <x-admin.required /></label>
                                    <input type="text" placeholder="{{ __('products.name_placeholder') }}"
                                           value="{{ old('name', $model->name ?? '') }}"
                                           class="form-control admin-form-control @error('name') is-invalid @enderror"
                                           id="productName" name="name">
                                    @error('name')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endif

                            <div class="admin-field">
                                <label for="Description" class="form-label">{{ __('products.description') }}</label>
                                <textarea class="form-control admin-form-control @error('description') is-invalid @enderror"
                                          placeholder="{{ __('products.description_placeholder') }}"
                                          id="Description" rows="3"
                                          name="description">{{ old('description', $model->description ?? '') }}</textarea>
                                @error('description')
                                    <div class="admin-field-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="admin-form-section">
                            <div class="admin-form-section-head">
                                <h2 class="admin-form-section-title">{{ __('products.classification') }}</h2>
                            </div>

                            <div class="admin-form-grid is-2">
                                <div class="admin-field">
                                    <label for="category_id" class="form-label">{{ __('products.category') }} <x-admin.required /></label>
                                    <select name="category_id" id="category_id"
                                            class="form-select admin-form-control @error('category_id') is-invalid @enderror" required>
                                        <option value="" @selected(old('category_id', $model->category_id ?? '') === '')>
                                            {{ __('products.choose') }}
                                        </option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" @selected(old('category_id', $model->category_id ?? '') == $category->id)>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="type_id" class="form-label">{{ __('products.type') }} <x-admin.required /></label>
                                    <select name="type_id" id="type_id"
                                            class="form-select admin-form-control @error('type_id') is-invalid @enderror" required>
                                        <option value="" @selected(old('type_id', $model->type_id ?? '') === '')>
                                            {{ __('products.choose') }}
                                        </option>
                                        @foreach ($types as $type)
                                            <option value="{{ $type->id }}" @selected(old('type_id', $model->type_id ?? '') == $type->id)>{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('type_id')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="season_id" class="form-label">{{ __('products.season') }} <x-admin.required /></label>
                                    <select name="season_id" id="season_id"
                                            class="form-select admin-form-control @error('season_id') is-invalid @enderror" required>
                                        <option value="" @selected(old('season_id', $model->season_id ?? '') === '')>
                                            {{ __('products.choose') }}
                                        </option>
                                        @foreach ($seasons as $season)
                                            <option value="{{ $season->id }}" @selected(old('season_id', $model->season_id ?? '') == $season->id)>{{ $season->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('season_id')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="productColor" class="form-label">{{ __('products.color') }} <x-admin.required /></label>
                                    <input type="text" name="color" id="productColor" class="form-control admin-form-control @error('color') is-invalid @enderror"
                                           placeholder="{{ __('products.color_placeholder') }}"
                                           value="{{ old('color', $model->color ?? '') }}">
                                    @error('color')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            @if (isset($guides) && $guides->isNotEmpty())
                                <div class="admin-field">
                                    <label for="guide_id" class="form-label">{{ __('guides.product_link') }}</label>
                                    <select name="guide_id" id="guide_id" class="form-select admin-form-control @error('guide_id') is-invalid @enderror">
                                        <option value="">—</option>
                                        @foreach ($guides as $g)
                                            <option value="{{ $g->id }}" @selected(old('guide_id', $model->guide_id ?? '') == $g->id)>{{ $g->title_en }}</option>
                                        @endforeach
                                    </select>
                                    @error('guide_id')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endif
                        </div>

                        @if (\Illuminate\Support\Facades\Schema::hasColumn('products', 'slug'))
                            <div class="admin-form-section">
                                <div class="admin-form-section-head">
                                    <h2 class="admin-form-section-title">{{ __('seo.title') }}</h2>
                                </div>
                                <div class="admin-form-grid is-2" dir="ltr">
                                    <div class="admin-field">
                                        <label for="product-slug" class="form-label">{{ __('guides.slug') }}</label>
                                        <input type="text" name="slug" id="product-slug" class="form-control admin-form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $model->slug ?? '') }}">
                                        @error('slug')
                                            <div class="admin-field-error">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="admin-field">
                                        <div class="form-check">
                                            <input type="checkbox" name="is_indexable" value="1" id="product-indexable" class="form-check-input" @checked(old('is_indexable', $model->is_indexable ?? true))>
                                            <label class="form-check-label" for="product-indexable">{{ __('seo.indexable') }}</label>
                                        </div>
                                    </div>
                                    <div class="admin-field">
                                        <label for="product-meta-title-en" class="form-label">{{ __('seo.meta_title_en') }}</label>
                                        <input type="text" name="meta_title_en" id="product-meta-title-en" class="form-control admin-form-control @error('meta_title_en') is-invalid @enderror" placeholder="{{ __('seo.meta_title_en') }}"
                                               value="{{ old('meta_title_en', $model->meta_title_en ?? '') }}">
                                        @error('meta_title_en')
                                            <div class="admin-field-error">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="admin-field">
                                        <label for="product-meta-title-ar" class="form-label">{{ __('seo.meta_title_ar') }}</label>
                                        <input type="text" name="meta_title_ar" id="product-meta-title-ar" class="form-control admin-form-control @error('meta_title_ar') is-invalid @enderror" dir="rtl" placeholder="{{ __('seo.meta_title_ar') }}"
                                               value="{{ old('meta_title_ar', $model->meta_title_ar ?? '') }}">
                                        @error('meta_title_ar')
                                            <div class="admin-field-error">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="admin-field">
                                        <label for="product-meta-description-en" class="form-label">{{ __('seo.meta_description_en') }}</label>
                                        <textarea name="meta_description_en" id="product-meta-description-en" class="form-control admin-form-control @error('meta_description_en') is-invalid @enderror" rows="2" placeholder="{{ __('seo.meta_description_en') }}">{{ old('meta_description_en', $model->meta_description_en ?? '') }}</textarea>
                                        @error('meta_description_en')
                                            <div class="admin-field-error">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="admin-field">
                                        <label for="product-meta-description-ar" class="form-label">{{ __('seo.meta_description_ar') }}</label>
                                        <textarea name="meta_description_ar" id="product-meta-description-ar" class="form-control admin-form-control @error('meta_description_ar') is-invalid @enderror" rows="2" dir="rtl" placeholder="{{ __('seo.meta_description_ar') }}">{{ old('meta_description_ar', $model->meta_description_ar ?? '') }}</textarea>
                                        @error('meta_description_ar')
                                            <div class="admin-field-error">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="admin-form-section">
                            <div class="admin-form-section-head">
                                <div>
                                    <h2 class="admin-form-section-title">{{ __('products.sizes') }} <x-admin.required /></h2>
                                    <p class="admin-form-section-desc">{{ __('products.sizes_hint') }}</p>
                                </div>
                            </div>
                            <div class="table-responsive product-sizes-wrap">
                                <table class="table table-sm align-middle mb-0 product-sizes-table">
                                    <thead>
                                        <tr>
                                            <th class="product-sizes-enabled">{{ __('products.size_enabled') }}</th>
                                            <th>{{ __('products.size_col') }}</th>
                                            <th class="product-sizes-qty">{{ __('products.qty') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($sizes as $size)
                                            @php
                                                $item = isset($model) && $model->productItems
                                                    ? $model->productItems->firstWhere('size', $size)
                                                    : null;
                                                $sizeId = 'size-'.preg_replace('/[^A-Za-z0-9_-]+/', '-', $size);
                                                $oldQuantities = old('quantities', []);
                                                $oldQty = array_key_exists($size, $oldQuantities)
                                                    ? $oldQuantities[$size]
                                                    : ($item?->quantity);
                                                $enabled = $oldQty !== null && $oldQty !== '';
                                            @endphp
                                            <tr>
                                                <td class="product-sizes-enabled">
                                                    <input class="form-check-input m-0 product-size-toggle" type="checkbox"
                                                           id="{{ $sizeId }}" name="sizes[{{ $size }}]"
                                                           value="{{ $size }}"
                                                           data-size-qty="qty-{{ $sizeId }}"
                                                           {{ $enabled ? 'checked' : '' }}>
                                                </td>
                                                <td>
                                                    <label class="form-check-label mb-0 fw-semibold" for="{{ $sizeId }}">{{ $size }}</label>
                                                </td>
                                                <td class="product-sizes-qty">
                                                    <input type="number" class="form-control form-control-sm product-size-qty"
                                                           id="qty-{{ $sizeId }}"
                                                           name="quantities[{{ $size }}]"
                                                           value="{{ $enabled ? $oldQty : '' }}"
                                                           placeholder="0" min="0"
                                                           @disabled(! $enabled)>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="product-sizes-add">
                                <input type="text" id="custom_size" name="custom_size"
                                       class="form-control form-control-sm admin-form-control @error('custom_size') is-invalid @enderror"
                                       value="{{ old('custom_size') }}"
                                       placeholder="{{ __('products.custom_size_placeholder') }}"
                                       maxlength="50" aria-label="{{ __('products.custom_size') }}">
                                <input type="number" id="custom_size_qty" name="custom_size_qty"
                                       class="form-control form-control-sm admin-form-control" value="{{ old('custom_size_qty') }}"
                                       placeholder="0" min="0" aria-label="{{ __('products.qty') }}">
                                <button type="button" class="admin-btn-secondary" id="addCustomSizeBtn">
                                    {{ __('products.add_size') }}
                                </button>
                            </div>
                            @error('custom_size')
                                <div class="admin-field-error">{{ $message }}</div>
                            @enderror
                            @error('quantities')
                                <div class="admin-field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="admin-form-section">
                            <div class="admin-form-section-head">
                                <h2 class="admin-form-section-title">{{ __('products.price_section') }}</h2>
                            </div>
                            <div class="admin-form-grid is-2">
                                <div class="admin-field">
                                    <label for="productPrice" class="form-label">{{ __('products.regular_price') }} <x-admin.required /></label>
                                    <input type="number" placeholder="80" id="productPrice"
                                           class="form-control admin-form-control @error('price') is-invalid @enderror" name="price"
                                           value="{{ old('price', $model->price ?? '') }}">
                                    @error('price')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="admin-field">
                                    <label for="productSale" class="form-label">{{ __('products.sale_price') }}</label>
                                    <input type="number" placeholder="0" min="0" max="100" id="productSale"
                                           class="form-control admin-form-control @error('sale') is-invalid @enderror" name="sale"
                                           value="{{ old('sale', $model->sale ?? '') }}">
                                    <p class="admin-field-hint">{{ __('products.sale_hint') }}</p>
                                    @error('sale')
                                        <div class="admin-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="admin-form-section">
                            <div class="admin-form-section-head">
                                <h2 class="admin-form-section-title">{{ __('products.images_section') }}</h2>
                            </div>
                            <div class="admin-field">
                                <p class="form-label">{{ __('products.upload_image') }}</p>
                                <label class="uploadDiv product-upload-dropzone" for="product-images-input">
                                    <input type="file" id="product-images-input" class="product-upload-input" multiple name="images[]" accept="image/jpeg,image/png,image/webp,image/gif">
                                    <span class="product-upload-copy">
                                        <i class="bx bx-cloud-upload"></i>
                                        <span class="product-upload-title">{{ __('products.drop_or_browse') }}</span>
                                        <span class="product-upload-hint">{{ __('products.allowed_images') }} — JPG, PNG, WEBP</span>
                                        <span class="product-upload-btn">{{ __('products.choose_files') }}</span>
                                    </span>
                                </label>
                                <div class="product-upload-previews" id="product-upload-previews" hidden></div>
                            </div>

                            <div class="admin-field">
                                <p class="form-label">{{ __('products.product_images') }}</p>
                                <div class="product-image-thumbs">
                                    @if ($model && $model->productImages)
                                        @foreach ($model->productImages as $image)
                                            <div class="product-image-thumb">
                                                <img src="{{ asset('storage/' . $image->images) }}"
                                                     class="imgDisplay" alt="" loading="lazy" decoding="async">
                                                <button type="submit" class="product-image-delete"
                                                        form="delete-image-{{ $image->id }}"
                                                        aria-label="{{ __('products.delete') }}"
                                                        title="{{ __('products.delete') }}">
                                                    <i class="bi bi-trash3-fill"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="admin-form-actions">
                            <button type="submit" class="admin-btn-primary" id="submitId">{{ __('products.submit') }}</button>
                        </div>
                    </form>

                    @if ($model && $model->productImages)
                        @foreach ($model->productImages as $image)
                            <form id="delete-image-{{ $image->id }}" method="POST" action="{{ route('image.delete', $image->id) }}" class="d-none" data-admin-confirm-danger="1">
                                @csrf
                            </form>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    function changeMainImage(smallImage) {
        const mainImage = document.getElementById('mainImage');
        mainImage.src = smallImage.src;

        // Optional: Add active class to the clicked thumbnail
        const thumbnails = document.querySelectorAll('.img-oneProduct-sub');
        thumbnails.forEach(thumb => thumb.classList.remove('img-selected'));
        smallImage.classList.add('img-selected');
    }

    function bindSizeRow(box) {
        const qty = document.getElementById(box.getAttribute('data-size-qty'));
        if (!qty || box.dataset.bound === '1') return;
        box.dataset.bound = '1';
        if (!box.checked) {
            qty.value = '';
            qty.disabled = true;
        }
        box.addEventListener('change', function () {
            if (box.checked) {
                qty.disabled = false;
                if (qty.value === '') {
                    qty.value = '0';
                }
                qty.focus();
            } else {
                qty.value = '';
                qty.disabled = true;
            }
        });
        qty.addEventListener('input', function () {
            box.checked = qty.value !== '';
        });
    }

    document.getElementById('prevent')?.addEventListener('submit', function () {
        document.querySelectorAll('.product-size-toggle').forEach(function (box) {
            const qty = document.getElementById(box.getAttribute('data-size-qty'));
            if (!qty) return;
            if (!box.checked) {
                qty.value = '';
                qty.disabled = true;
            } else {
                qty.disabled = false;
            }
        });
    });

    document.querySelectorAll('.product-size-toggle').forEach(bindSizeRow);

    function sizeKey(value) {
        return String(value || '').trim().toLowerCase();
    }

    function sizeAlreadyListed(name) {
        const wanted = sizeKey(name);
        if (!wanted) return false;
        return [...document.querySelectorAll('.product-sizes-table tbody label')].some(function (label) {
            return sizeKey(label.textContent) === wanted;
        }) || [...document.querySelectorAll('.product-sizes-table input[name^="quantities["]')].some(function (input) {
            const match = input.name.match(/^quantities\[(.*)\]$/);
            return match && sizeKey(match[1]) === wanted;
        });
    }

    function slugSizeId(name) {
        return 'size-' + String(name).replace(/[^A-Za-z0-9_-]+/g, '-') + '-' + Date.now();
    }

    async function addCustomSizeRow() {
        const nameInput = document.getElementById('custom_size');
        const qtyInput = document.getElementById('custom_size_qty');
        const name = (nameInput?.value || '').trim();
        if (!name) {
            nameInput?.focus();
            return;
        }
        if (sizeAlreadyListed(name)) {
            if (window.AdminConfirm) {
                await AdminConfirm.alert({ message: @json(__('products.size_exists')) });
            }
            return;
        }
        const addMessage = window.AdminConfirm && AdminConfirm.addSizeMessage
            ? AdminConfirm.addSizeMessage(name)
            : @json(__('admin.confirm_add_size'));
        const confirmed = window.AdminConfirm
            ? await AdminConfirm.ask({ message: addMessage.replace(':size', name) })
            : true;
        if (!confirmed) {
            return;
        }
        const qty = qtyInput?.value === '' ? '0' : qtyInput.value;
        const sizeId = slugSizeId(name);
        const tbody = document.querySelector('.product-sizes-table tbody');
        const tr = document.createElement('tr');

        const enabledTd = document.createElement('td');
        enabledTd.className = 'product-sizes-enabled';
        const checkbox = document.createElement('input');
        checkbox.className = 'form-check-input m-0 product-size-toggle';
        checkbox.type = 'checkbox';
        checkbox.id = sizeId;
        checkbox.name = 'sizes[' + name + ']';
        checkbox.value = name;
        checkbox.setAttribute('data-size-qty', 'qty-' + sizeId);
        checkbox.checked = true;
        enabledTd.appendChild(checkbox);

        const labelTd = document.createElement('td');
        const label = document.createElement('label');
        label.className = 'form-check-label mb-0 fw-semibold';
        label.htmlFor = sizeId;
        label.textContent = name;
        labelTd.appendChild(label);

        const qtyTd = document.createElement('td');
        qtyTd.className = 'product-sizes-qty';
        const qtyField = document.createElement('input');
        qtyField.type = 'number';
        qtyField.className = 'form-control form-control-sm product-size-qty';
        qtyField.id = 'qty-' + sizeId;
        qtyField.name = 'quantities[' + name + ']';
        qtyField.value = qty;
        qtyField.placeholder = '0';
        qtyField.min = '0';
        qtyTd.appendChild(qtyField);

        tr.appendChild(enabledTd);
        tr.appendChild(labelTd);
        tr.appendChild(qtyTd);
        tbody.appendChild(tr);
        bindSizeRow(checkbox);
        nameInput.value = '';
        qtyInput.value = '';
        tr.scrollIntoView({ block: 'nearest' });
    }

    document.getElementById('addCustomSizeBtn')?.addEventListener('click', addCustomSizeRow);
    document.getElementById('custom_size')?.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            addCustomSizeRow();
        }
    });
    document.getElementById('custom_size_qty')?.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            addCustomSizeRow();
        }
    });

    function openImage(img) {
        // Create a div element for the overlay
        var overlay = document.createElement('div');
        overlay.style.position = 'fixed';
        overlay.style.top = '0';
        overlay.style.left = '0';
        overlay.style.width = '100%';
        overlay.style.height = '100%';
        overlay.style.backgroundColor = 'rgba(0, 0, 0, 0.8)';
        overlay.style.display = 'flex';
        overlay.style.alignItems = 'center';
        overlay.style.justifyContent = 'center';
        overlay.style.zIndex = '999999999999';

        // Create an image element to display the clicked image
        var largeImg = document.createElement('img');
        largeImg.src = img.src;
        largeImg.style.maxWidth = '90%';
        largeImg.style.maxHeight = '90%';

        // Add the image to the overlay
        overlay.appendChild(largeImg);

        // Add the overlay to the body
        document.body.appendChild(overlay);

        // Close the overlay when clicking outside the image
        overlay.onclick = function (event) {
            if (event.target === overlay) {
                document.body.removeChild(overlay);
            }
        };
    }

    (function () {
        const input = document.getElementById('product-images-input');
        const previews = document.getElementById('product-upload-previews');
        const dropzone = document.querySelector('.product-upload-dropzone');
        if (!input || !previews) {
            return;
        }

        function renderPreviews() {
            previews.replaceChildren();
            const files = Array.from(input.files || []);
            previews.hidden = files.length === 0;
            files.forEach(function (file) {
                const figure = document.createElement('figure');
                figure.className = 'product-upload-preview';
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.alt = file.name;
                const caption = document.createElement('figcaption');
                caption.textContent = file.name;
                figure.appendChild(img);
                figure.appendChild(caption);
                previews.appendChild(figure);
            });
        }

        input.addEventListener('change', renderPreviews);
        if (dropzone) {
            dropzone.addEventListener('dragover', function (event) {
                event.preventDefault();
                dropzone.classList.add('is-dragover');
            });
            dropzone.addEventListener('dragleave', function () {
                dropzone.classList.remove('is-dragover');
            });
            dropzone.addEventListener('drop', function () {
                dropzone.classList.remove('is-dragover');
            });
        }
    })();
</script>

<x-admin.footer />
