@extends('layouts.app')

@section('title', 'Payment Required')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card card-dark p-3 text-center border-0 shadow-lg">
                    <div class="mb-3">
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning mx-auto mb-2"
                            style="width: 50px; height: 50px; border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-qr-code-scan fs-3"></i>
                        </div>
                        <h4 class="fw-bold text-white mb-1">Payment Required</h4>
                        <p class="text-muted small mb-0">Scan QR to pay via PhonePe</p>
                    </div>

                    <div class="position-relative d-inline-block mx-auto mb-3">
                        <div class="bg-white p-2 rounded-3 overflow-hidden position-relative" style="width: 196px; height: 196px;">
                            <img src="{{ asset('images/qr-code.png') }}" id="qrImage" alt="Payment QR Code" class="img-fluid"
                                style="max-width: 180px; filter: blur(20px); opacity: 0; transition: all 0.5s ease;">
                            
                            <div id="qrOverlay" class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" 
                                style="z-index: 10; background: #f8f9fa;">
                                <button type="button" onclick="revealQR()" class="btn btn-dark btn-sm rounded-pill px-3 shadow-sm border-0" style="background: #16162a;">
                                    <i class="bi bi-eye me-1"></i> Show QR
                                </button>
                            </div>
                        </div>
                    </div>

                    <script>
                        function revealQR() {
                            const img = document.getElementById('qrImage');
                            const overlay = document.getElementById('qrOverlay');
                            img.style.filter = 'none';
                            img.style.opacity = '1';
                            overlay.style.opacity = '0';
                            setTimeout(() => {
                                overlay.style.display = 'none';
                            }, 500);
                        }
                    </script>

                    <div
                        class="bg-dark bg-opacity-50 p-3 rounded-3 text-start mb-3 border border-secondary border-opacity-10">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted small">Event:</span>
                            <span class="fw-bold text-white small text-truncate ms-2">{{ $booking->event->title }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted small">Total Amount:</span>
                            <span class="fw-bold text-primary">₹{{ number_format($booking->total_price) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mt-2 pt-2 border-top border-secondary border-opacity-10">
                            <span class="text-muted" style="font-size: 0.7rem;">Ref:</span>
                            <span class="text-white" style="font-size: 0.7rem;">{{ $booking->booking_ref }}</span>
                        </div>
                    </div>

                    <form action="{{ route('bookings.confirm', $booking) }}" method="POST" class="text-start">
                        @csrf
                        <div class="mb-3">
                            <label for="payment_ref" class="form-label text-muted" style="font-size: 0.75rem;">Transaction
                                ID</label>
                            <input type="text" name="payment_ref" id="payment_ref"
                                class="form-control form-control-dark py-2 small" placeholder="Enter Transaction ID"
                                required>
                        </div>

                        <button type="submit" class="btn btn-primary-custom w-100 py-2">
                            Confirm Payment
                        </button>
                    </form>

                    <form action="{{ route('bookings.cancel', $booking) }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit" class="btn btn-link text-muted text-decoration-none py-0"
                            style="font-size: 0.8rem;">
                            Cancel and go back
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection