@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row bg-white rounded-4 p-4 shadow-sm">
        <div class="col-md-7">
            <h4 class="mb-4 fw-bold">Payment Details</h4>
            <form method="POST" action="{{ route('checkout.process') }}" id="paymentForm">
                @csrf
                <h5 class="fw-bold text-warning mb-3">Shipping Information</h5>
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" class="form-control" name="first_name" required>
                    </div>
                    <div class="col mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" class="form-control" name="last_name" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Phone Number</label>
                    <input type="text" class="form-control" name="phone" placeholder="+855 12 345 678" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <input type="text" class="form-control" name="address" placeholder="12 Norodom Blvd" required>
                </div>
                <button type="button" class="btn btn-warning btn-lg w-100 fw-bold" onclick="showQRCode('{{ $grandTotal }}')">
                    Pay ${{ number_format($grandTotal, 2) }}
                </button>
            </form>
        </div>

        <div class="col-md-5">
            <div class="card bg-light p-4 rounded-4">
                @foreach($cartItems as $item)
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span>{{ $item['product']->name }} ({{ $item['qty'] }})</span>
                        <strong>${{ number_format($item['item_total'], 2) }}</strong>
                    </div>
                @endforeach
                <div class="d-flex justify-content-between fw-bold fs-5 mt-3">
                    <span>Total</span>
                    <span class="text-success">${{ number_format($grandTotal, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="qrModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); z-index:9999; align-items:center; justify-content:center;">
    <div class="bg-white p-4 rounded-4 text-center" style="max-width:400px; width:90%;">
        <h3 class="fw-bold">Scan to Pay</h3>
        <p class="text-muted small">Scan this ABA QR code with your mobile banking app.</p>
        <img id="qrImage" src="" alt="ABA QR" style="width:240px; height:240px; border-radius:12px;" class="my-2">
        <p id="paymentAmount" class="fw-bold text-warning fs-5 mb-1"></p>
        <p id="paymentTimer" class="fw-bold small"></p>
        <p class="small text-muted">ABA KHR: <strong>500 558 182</strong> | USD: <strong>010 827 122</strong><br>Name: <strong>E_Mobile Shop</strong></p>
        <button type="button" class="btn btn-warning fw-bold" id="completePaymentButton" onclick="document.getElementById('paymentForm').submit()">Payment Complete</button>
        <button type="button" class="btn btn-secondary ms-2" onclick="document.getElementById('qrModal').style.display='none'">Close</button>
    </div>
</div>

<script>
let timerInt = null;
function showQRCode(amount) {
    const data = `ABA QR | Name: E_Mobile Shop | KHR: 500 558 182 | USD: 010 827 122 | Amount: $${amount}`;
    document.getElementById('qrImage').src = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' + encodeURIComponent(data);
    document.getElementById('paymentAmount').textContent = `Amount: $${amount}`;
    document.getElementById('qrModal').style.display = 'flex';
    let left = 30;
    clearInterval(timerInt);
    timerInt = setInterval(() => {
        left--;
        document.getElementById('paymentTimer').textContent = `Time left: 00:${String(left).padStart(2, '0')}`;
        if (left <= 0) { clearInterval(timerInt); document.getElementById('completePaymentButton').disabled = true; }
    }, 1000);
}
</script>
@endsection