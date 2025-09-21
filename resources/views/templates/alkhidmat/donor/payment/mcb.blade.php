<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Deposit with Stripe</title>
    <script type='text/javascript' src="https://mcbpk.gateway.mastercard.com/checkout/version/56/checkout.js"
            data-error="{{ route('ipn.mcb',['t'=>$data->trx]) }}"
            data-complete="{{ route('ipn.mcb',['t'=>$data->trx]) }}"
            data-cancel="{{ route('donor.checkout') }}">
    </script>
</head>
<body>

<script>
    Checkout.configure({
        merchant: '<?php echo $data->McbAcc->publishable_key ?>',
        order: {
            amount: '<?php echo $data->amount ?>',
            currency: '<?php echo $data->currency ?>',
            description: 'General donation',
            id: '<?php echo $data->track ?>'
        },
        session: {
            id: "<?php echo $data->sessionID ?>"
        },
        interaction: {
            //operation: 'AUTHORIZE', // set this field to 'PURCHASE' for Hosted Checkout to perform a Pay Operation.
            operation: 'PURCHASE', // set this field to 'PURCHASE' for Hosted Checkout to perform a Pay Operation.
            merchant: {
                name: 'Alkhidmat Foundation Pakistan',
                address: {
                    line1: 'Mansura',
                    line2: 'Multan Road Lahore'
                }
            },
            displayControl: {
                billingAddress  : 'HIDE',
                customerEmail   : 'HIDE',
                orderSummary    : 'HIDE',
                shipping        : 'HIDE'
            }
        }
    });
    Checkout.showLightbox();
    //Checkout.showPaymentPage();
</script>
</body>
</html>
