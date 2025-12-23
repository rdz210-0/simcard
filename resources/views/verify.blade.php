@extends('layouts.app')

@section('content')
    <div class="d-flex flex-column justify-content-center align-items-center min-vh-100 py-5 bg-body-tertiary">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="max-width: 480px; width: 100%;">
            <div class="card-body p-5 text-center">
                <!-- Icon -->
                <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle mb-4"
                    style="width: 64px; height: 64px;">
                    <span class="material-symbols-outlined fs-2">lock</span>
                </div>

                <!-- Title & Description -->
                <h1 class="h3 fw-bold text-dark mb-3">Verifikasi Identitas</h1>
                <p class="text-secondary small mb-4 lh-base">
                    Kami telah mengirimkan kode 6 digit ke email bisnis Anda <span
                        class="fw-bold text-dark">budi@tokocell.com</span>.
                </p>

                <!-- OTP Inputs -->
                <form method="POST" action="{{ route('verify.submit') }}" id="otpForm">
                    @csrf

                    <input type="hidden" name="otp" id="otp">

                    <div class="d-flex justify-content-center gap-2 mb-4" id="otpInputs">
                        @for ($i = 0; $i < 6; $i++)
                            <input type="text" class="form-control text-center fs-4 fw-bold rounded-3 otp-input"
                                style="width: 50px; height: 60px;" maxlength="1" inputmode="numeric"
                                autocomplete="one-time-code">
                        @endfor
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold mb-4">
                        Verifikasi Akun
                    </button>
                </form>
                <button type="button" id="resendBtn" class="btn btn-link p-0 fw-bold text-primary text-decoration-none"
                    disabled>
                    Kirim Ulang
                </button>

                <div class="mt-2">
                    <span id="countdownBadge" class="badge bg-light text-secondary border fw-medium px-3 py-1">
                        01:00
                    </span>
                </div>

            </div>

            <!-- Back to Login -->
            <div class="card-footer bg-light border-top p-3 text-center">
                <a href="{{ route('login') }}"
                    class="text-decoration-none text-secondary small fw-medium d-inline-flex align-items-center gap-2">
                    <span class="material-symbols-outlined fs-6">arrow_back</span>
                    Kembali ke Login
                </a>
            </div>
        </div>
    </div>

    <style>
        /* Clean layout overrides if needed since we are using layouts.app but want a centered look */
        /* Assuming layouts.app has a navbar, we might want to hide it or just live with it as per request */
        .form-control:focus {
            border-color: #3d9cf5;
            box-shadow: 0 0 0 4px rgba(61, 156, 245, 0.1);
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const inputs = document.querySelectorAll('.otp-input');
            const hiddenOtp = document.getElementById('otp');
            const resendBtn = document.getElementById('resendBtn');
            const countdownBadge = document.getElementById('countdownBadge');

            // SAFETY CHECK (biar gak crash)
            if (!resendBtn || !countdownBadge || !hiddenOtp || inputs.length === 0) {
                console.error('OTP elements not found');
                return;
            }

            /* =========================
               OTP INPUT LOGIC
            ========================= */
            inputs.forEach((input, index) => {
                input.addEventListener('input', () => {
                    input.value = input.value.replace(/[^0-9]/g, '');

                    if (input.value && inputs[index + 1]) {
                        inputs[index + 1].focus();
                    }

                    syncOtp();
                });

                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Backspace' && !input.value && inputs[index - 1]) {
                        inputs[index - 1].focus();
                    }
                });
            });

            /* OTP Paste Support */
            document.addEventListener('paste', (e) => {
                const pasted = e.clipboardData.getData('text').replace(/\D/g, '');

                if (pasted.length === 6) {
                    inputs.forEach((input, i) => {
                        input.value = pasted[i] || '';
                    });
                    syncOtp();
                    inputs[5].focus();
                }
            });

            function syncOtp() {
                let otp = '';
                inputs.forEach(input => otp += input.value);
                hiddenOtp.value = otp;
            }

            /* =========================
               COUNTDOWN RESEND OTP
            ========================= */
            let seconds = 60;
            let timer = null;

            function startCountdown() {
                resendBtn.disabled = true;
                seconds = 60;

                timer = setInterval(() => {
                    seconds--;

                    const m = String(Math.floor(seconds / 60)).padStart(2, '0');
                    const s = String(seconds % 60).padStart(2, '0');
                    countdownBadge.textContent = `${m}:${s}`;

                    if (seconds <= 0) {
                        clearInterval(timer);
                        resendBtn.disabled = false;
                        countdownBadge.textContent = 'Kirim ulang tersedia';
                    }
                }, 1000);
            }

            startCountdown();

            /* =========================
               RESEND OTP ACTION
            ========================= */
            resendBtn.addEventListener('click', () => {
                resendBtn.disabled = true;
                countdownBadge.textContent = 'Mengirim ulang...';

                fetch('{{ route("otp.resend") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            startCountdown();
                        } else {
                            countdownBadge.textContent = 'Gagal kirim OTP';
                            resendBtn.disabled = false;
                        }
                    })
                    .catch(() => {
                        countdownBadge.textContent = 'Error koneksi';
                        resendBtn.disabled = false;
                    });
            });

        });
    </script>


@endsection