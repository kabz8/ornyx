@csrf
<div class="row">
    <div class="col-md-6 mb-2"><label>Category</label><select class="form-select" name="category_id">@foreach($categories as $category)<option value="{{ $category->id }}" {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>@endforeach</select></div>
    <div class="col-md-6 mb-2"><label>Name</label><input class="form-control" name="name" value="{{ old('name',$product->name ?? '') }}"></div>
    <div class="col-md-6 mb-2"><label>SKU</label><input class="form-control" name="sku" value="{{ old('sku',$product->sku ?? '') }}"></div>
    <div class="col-md-6 mb-2"><label>Price</label><input type="number" step="0.01" class="form-control" name="price" value="{{ old('price',$product->price ?? '') }}"></div>
    <div class="col-md-6 mb-2"><label>Stock</label><input type="number" class="form-control" name="stock_quantity" value="{{ old('stock_quantity',$product->stock_quantity ?? 0) }}"></div>
    <div class="col-md-6 mb-2"><label>Low Stock Threshold</label><input type="number" class="form-control" name="low_stock_threshold" value="{{ old('low_stock_threshold',$product->low_stock_threshold ?? 5) }}"></div>
    <div class="col-md-12 mb-2"><label>Description</label><textarea class="form-control" name="description">{{ old('description',$product->description ?? '') }}</textarea></div>
    <div class="col-md-6 mb-2"><label>Image</label><input type="file" class="form-control" name="image"></div>
    <div class="col-md-6 mb-2 align-self-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}><label class="form-check-label">Active</label></div></div>
</div>
<button class="btn btn-primary">{{ $buttonLabel }}</button>
