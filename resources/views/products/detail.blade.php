@extends('layouts.app')

@section('content')
<div class="container py-4">
    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm mb-3">← Back to Store</a>

    @php
        $defaultImageUrl = $product->image
            ? (\Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://'])
                ? $product->image
                : asset('storage/' . ltrim($product->image, '/')))
            : asset('images/no-image.png');

        $variantsJson = $product->variants->map(function ($v) {
            $imgUrl = null;
            if (!empty($v->image)) {
                $imgUrl = \Illuminate\Support\Str::startsWith($v->image, ['http://', 'https://'])
                    ? $v->image
                    : asset('storage/' . ltrim($v->image, '/'));
            }

            return [
                'id' => $v->id,
                'color' => trim((string) $v->color),
                'storage' => trim((string) $v->storage),
                'image' => $imgUrl,
            ];
        })->values();

        $colors = $variantsJson->pluck('color')->filter()->unique()->values();
    @endphp

    <div class="row g-4">
        {{-- Left: Product Image --}}
        <div class="col-md-5">
            <img id="product-main-image"
                 src="{{ $defaultImageUrl }}"
                 alt="{{ $product->name }}"
                 class="img-fluid rounded shadow-sm">
        </div>

        {{-- Right: Product Info + Color & Storage Form --}}
        <div class="col-md-7">
            <h2>{{ $product->name }}</h2>
            <h4 class="text-primary mb-3">${{ number_format((float) $product->price, 2) }}</h4>
            <p class="text-muted">{{ $product->description }}</p>

            <form action="{{ route('cart.add', $product->id) }}" method="POST" id="add-to-cart-form" class="mt-4">
                @csrf
                <input type="hidden" name="variant_id" id="variant-id-input" value="{{ $product->variants->first()?->id }}">

                @if ($colors->isNotEmpty())
                    <div class="mb-3" style="max-width: 340px;">
                        <label for="color-select" class="form-label fw-semibold">Color</label>
                        <select id="color-select" class="form-select mb-3">
                            @foreach ($colors as $color)
                                <option value="{{ $color }}">{{ $color }}</option>
                            @endforeach
                        </select>

                        <label for="storage-select" class="form-label fw-semibold">Storage</label>
                        <select id="storage-select" class="form-select"></select>
                        <div id="variant-warning" class="form-text text-danger d-none">
                            This color and storage combination is unavailable.
                        </div>
                    </div>
                @endif

                <button type="submit" class="btn btn-primary" id="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>
    </div>
</div>

@if ($colors->isNotEmpty())
<script type="application/json" id="product-variants">@json($variantsJson)</script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const variants = JSON.parse(document.getElementById('product-variants').textContent);
    const mainImage = document.getElementById('product-main-image');
    const defaultImage = mainImage ? mainImage.src : '';
    const colorSelect = document.getElementById('color-select');
    const storageSelect = document.getElementById('storage-select');
    const variantInput = document.getElementById('variant-id-input');
    const submitBtn = document.getElementById('add-to-cart-btn');
    const warningText = document.getElementById('variant-warning');

    function syncStorageAndVariant() {
      const selectedColor = (colorSelect.value || '').trim();
      const matching = variants.filter(v => v.color === selectedColor && v.storage !== '');
      const storages = [...new Set(matching.map(v => v.storage))];

      const previousStorage = storageSelect.value;
      storageSelect.innerHTML = '';

      storages.forEach(storage => {
        const opt = document.createElement('option');
        opt.value = storage;
        opt.textContent = storage;
        storageSelect.appendChild(opt);
      });

      if (storages.includes(previousStorage)) {
        storageSelect.value = previousStorage;
      }

      const activeVariant = matching.find(v => v.storage === storageSelect.value) || matching[0];
      if (activeVariant) {
        variantInput.value = activeVariant.id;
        submitBtn.disabled = false;
        warningText.classList.add('d-none');
      } else {
        variantInput.value = '';
        submitBtn.disabled = true;
        warningText.classList.remove('d-none');
      }

      const colorWithImage =
        (activeVariant && activeVariant.image) ||
        variants.find(v => v.color === selectedColor && v.image)?.image ||
        defaultImage;

      if (mainImage) {
        mainImage.src = colorWithImage;
      }
    }

    colorSelect.addEventListener('change', syncStorageAndVariant);
    storageSelect.addEventListener('change', syncStorageAndVariant);
    syncStorageAndVariant();
  });
</script>
@endif
@endsection