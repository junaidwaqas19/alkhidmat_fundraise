<table style="width: 100%; border-collapse: collapse;" border="1" bordercolor="#000000" cellpadding="2" cellspacing="0">
    <tr>
        <th style="text-align: left; background-color: #f1f1f1; width: 30%">ON ACCOUNT OF</th>
        <th style="text-align: center; background-color: #f1f1f1; width: 10%">Price/Unit</th>
        <th style="text-align: center; background-color: #f1f1f1; width: 10%">Qty./Child/Student</th>
        <th style="text-align: center; background-color: #f1f1f1; width: 10%">Months</th>
        <th style="text-align: center; background-color: #f1f1f1; width: 20%">Amount-(PKR)</th>
    </tr>
    <?php
    //$total = 0;
    foreach($generalDonationTransaction->cart['items'] as $cartItem){
    //$total += ($cartItem['quantity'] * $cartItem['price']);
    ?>
    <tr>
        <td style="text-align: left"><?php echo $cartItem['name'] ?></td>
        <td style="text-align: left"><?php echo $cartItem['price'] ?></td>
        <td style="text-align: center"><?php echo $cartItem['qty'] ?></td>
        <td style="text-align: center"><?php
            echo ((bool)$cartItem['enable_monthly'] ? ( $cartItem['months'] ) : '');
            ?></td>
        <td style="text-align: center"><?php echo number_format(getItemTotal($cartItem)); ?></td>

    </tr>
    <?php } ?>
    <tr>
        <th style="text-align: right">TOTAL-(PKR)</th>
        <td></td>
        <td></td>
        <td></td>
        <td style="text-align: center"><?php echo number_format($generalDonationTransaction->total); ?></td>
    </tr>
</table>
