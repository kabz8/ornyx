@extends('layouts.app')
@section('content')
<h5>Settings</h5>
<form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">@csrf
    <div class="row">
        <div class="col-md-6 mb-2"><label>Shop Name</label><input name="shop_name" class="form-control" value="{{ $settings['shop_name'] ?? 'Ornyx Perfumes' }}"></div>
        <div class="col-md-6 mb-2"><label>Phone</label><input name="phone_number" class="form-control" value="{{ $settings['phone_number'] ?? '' }}"></div>
        <div class="col-md-6 mb-2"><label>Address</label><input name="address" class="form-control" value="{{ $settings['address'] ?? '' }}"></div>
        <div class="col-md-6 mb-2"><label>Tagline</label><input name="tagline" class="form-control" value="{{ $settings['tagline'] ?? '' }}"></div>
        <div class="col-md-6 mb-2"><label>Currency</label><input name="currency" class="form-control" value="{{ $settings['currency'] ?? 'KES' }}"></div>
        <div class="col-md-6 mb-2"><label>Tax Rate (%)</label><input name="default_tax_rate" type="number" step="0.01" class="form-control" value="{{ $settings['default_tax_rate'] ?? '0' }}"></div>
        <div class="col-md-6 mb-2"><label>Logo</label><input name="logo" type="file" class="form-control"></div>
        <div class="col-md-12 mb-2"><label>Receipt Footer</label><textarea name="receipt_footer_text" class="form-control">{{ $settings['receipt_footer_text'] ?? '' }}</textarea></div>
        <div class="col-md-12 mb-2"><label>Receipt Marketing Text</label><textarea name="receipt_marketing_text" class="form-control">{{ $settings['receipt_marketing_text'] ?? '' }}</textarea></div>
        <div class="col-md-6 mb-2"><label>Till Number</label><input name="till_number" class="form-control" value="{{ $settings['till_number'] ?? '3306381' }}"></div>
        <div class="col-md-6 mb-2"><div class="form-check"><input class="form-check-input" type="checkbox" name="auto_print_receipt" value="1" {{ ($settings['auto_print_receipt'] ?? '0') === '1' ? 'checked' : '' }}><label class="form-check-label">Auto print receipt</label></div></div>
    </div>
    <button class="btn btn-primary">Save Settings</button>
</form>
@endsection
