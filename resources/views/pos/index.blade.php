@extends('layouts.app')

@section('content')
<style>
    .category-filter.active { background: #0f766e; color: #fff; border-color: #0f766e; }
    .pos-product-btn { min-height: 130px; }
    .pos-thumb {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        object-fit: cover;
        margin-right: 8px;
        border: 1px solid #e5e7eb;
    }
</style>
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <input id="search" class="form-control mb-3" placeholder="Search products...">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <button type="button" class="btn btn-sm btn-outline-secondary category-filter active" data-category="all">All</button>
                    @foreach($categories as $category)
                        <button type="button" class="btn btn-sm btn-outline-secondary category-filter" data-category="{{ $category->id }}">{{ $category->name }}</button>
                    @endforeach
                </div>
                <div class="row g-2" id="product-grid">
                    @foreach($products as $product)
                        <div class="col-md-4 product-item" data-name="{{ strtolower($product->name) }}" data-category="{{ $product->category_id }}">
                            <button type="button" class="btn btn-outline-dark w-100 text-start pos-product-btn" onclick='addItem(@json($product))'>
                                <div class="d-flex align-items-center mb-2">
                                    @if($product->image)
                                        <img class="pos-thumb" src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
                                    @endif
                                    <strong>{{ $product->name }}</strong>
                                </div>
                                <small>{{ $product->category->name ?? '-' }}</small><br>
                                <small>KES {{ number_format($product->price,2) }} | Stock: {{ $product->stock_quantity }}</small>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <form action="{{ route('pos.checkout') }}" method="POST" id="checkout-form">
            @csrf
            <div class="card">
                <div class="card-header">Cart</div>
                <div class="card-body">
                    <div id="cart-items" class="small mb-3">No items selected.</div>
                    <div class="mb-2"><input name="customer_name" class="form-control form-control-sm" placeholder="Customer name (optional)"></div>
                    <div class="mb-2">
                        <select name="order_type" class="form-select form-select-sm">
                            <option value="">Order type</option>
                            <option value="walk-in">Walk-in</option>
                            <option value="delivery">Delivery</option>
                            <option value="pickup">Pick up</option>
                            <option value="gift-order">Gift order</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <select name="payment_method" class="form-select form-select-sm" id="payment-method">
                            <option value="cash">Cash</option><option value="mpesa">M-Pesa</option><option value="card">Card</option>
                        </select>
                    </div>
                    <div class="mb-2"><input name="payment_reference" class="form-control form-control-sm" placeholder="Reference (optional)"></div>
                    <div class="mb-2"><input name="amount_paid" type="number" step="0.01" min="0" class="form-control form-control-sm" placeholder="Amount paid"></div>
                    <div class="mb-2"><strong>Total: KES <span id="total">0.00</span></strong></div>
                    <div id="hidden-items"></div>
                    <button class="btn btn-primary w-100">Checkout</button>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
const cart = {};
function addItem(p){ if(!cart[p.id]){cart[p.id]={...p,quantity:0}} cart[p.id].quantity++; renderCart(); }
function changeQty(id,d){ if(!cart[id]) return; cart[id].quantity+=d; if(cart[id].quantity<=0) delete cart[id]; renderCart(); }
function renderCart(){
  const wrap=document.getElementById('cart-items'); const hidden=document.getElementById('hidden-items'); let total=0; let html='';
  Object.values(cart).forEach((item,i)=>{ total += item.quantity*parseFloat(item.price); html += `<div class='d-flex justify-content-between mb-1'><span>${item.name}</span><span><button type='button' class='btn btn-sm btn-light' onclick='changeQty(${item.id},-1)'>-</button> ${item.quantity} <button type='button' class='btn btn-sm btn-light' onclick='changeQty(${item.id},1)'>+</button></span></div>`; html += `<input type='hidden' name='items[${i}][product_id]' value='${item.id}'><input type='hidden' name='items[${i}][quantity]' value='${item.quantity}'><input type='hidden' name='items[${i}][unit_price]' value='${item.price}'>`; });
  wrap.innerHTML = html || 'No items selected.'; hidden.innerHTML = html ? html.replace(/<div.*?<\/div>/g,'') : ''; document.getElementById('total').innerText = total.toFixed(2);
}
document.getElementById('search').addEventListener('input', function(){
  applyFilters();
});
let activeCategory = 'all';
document.querySelectorAll('.category-filter').forEach(btn => {
  btn.addEventListener('click', function () {
    activeCategory = this.dataset.category;
    document.querySelectorAll('.category-filter').forEach(b => b.classList.remove('active'));
    this.classList.add('active');
    applyFilters();
  });
});
function applyFilters(){
  const q = document.getElementById('search').value.toLowerCase();
  document.querySelectorAll('.product-item').forEach(el => {
    const matchesSearch = el.dataset.name.includes(q);
    const matchesCategory = activeCategory === 'all' || el.dataset.category === activeCategory;
    el.style.display = (matchesSearch && matchesCategory) ? '' : 'none';
  });
}
</script>
@endsection
