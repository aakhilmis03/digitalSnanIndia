<!DOCTYPE html>
<html>

<head>
    <title>Pay Now</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>

<body onload="payNow()">

    <script>
        function payNow() {
            var options = {
                // "key": "rzp_live_Rl0qm0AlIUKZUF",
                "key": "rzp_test_Rj686Usm58CJj2",
                "amount": "{{ $result->amount }}",
                "currency": "INR",
                "name": "Digital Snaan",
                "description": "Payment for Order",
                "order_id": "{{ $result->order_id }}",

                // SUCCESS
                // "handler": function (response){
                //     window.location.href = "{{ url('payment/success') }}?payment_id=" + response.razorpay_payment_id;
                // },
                
                "handler": function (response) {
                    window.location.href = "{{ url('payment/success') }}?payment_id="
                        + response.razorpay_payment_id
                        + "&order_id=" + response.razorpay_order_id;
                },

                // CANCEL / CLOSE BUTTON
                "modal": {
                    "ondismiss": function () {
                        window.location.href = "{{ url('payment/cancel') }}";
                    }
                },

                "prefill": {
                    "name": "{{$result->full_name}}",
                    "email": "{{$result->email}}",
                    "contact": "{{$result->whatsapp}}"
                },
                "theme": {
                    "color": "#3399cc"
                }
            };

            var rzp1 = new Razorpay(options);

            // PAYMENT FAILED (Card declined, insufficient funds etc.)
            rzp1.on('payment.failed', function (response) {
                window.location.href = "{{ url('payment/failed') }}";
            });

            rzp1.open();
        }
    </script>


</body>

</html>