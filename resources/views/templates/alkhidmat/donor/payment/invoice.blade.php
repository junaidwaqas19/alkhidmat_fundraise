<!DOCTYPE html>
<html>
<head>
    <title>Donation Slip</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* page[size="A4"] {
            width: 21cm;
            height: 29.7cm;
        } */
        @page {
            size: 21cm 29.7cm;
            margin: 7mm 6mm 7mm 6mm;
        }
        page {
            width: 21cm;
            height: 29.7cm;
            margin: 0;
            padding: 0;
            background: white;
            display: block;
        }
     .page-break {
          page-break-after: always;
    }
    </style>
</head>
<body style="margin: 0 auto; padding: 0;">
<page size="A4">
    <table style="font-size: 11pt;color: #000000;font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;line-height: 16pt; margin:0 0; width: 19.5cm" bgcolor="#ffffff" border="0" cellpadding="0" cellspacing="0">

        <!-- header -->
        <thead>
        <tr>
            <td>
                <table border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <!-- logo -->
                        <td style=" text-align: left">
                            <img style="border: 0; width:150px; height: auto; margin: 10px" src="assets/images/Alkhidmat_Foundation_Pakistan-logo.png" alt="Alkhidmat Foundation Pakistan">

                        </td>
                        <!-- /-logo -->
                        <td style="vertical-align: middle; text-align: right;width:100px;">
                               <img style="border: 0; width:150px; height: auto; margin: 10px 10px 0 10px" src="assets/images/bureau-veritas-logo.jpg" alt="Bureau veritas">

                            <b>Donor Copy</b>
                           <!--  <p style="border-bottom: 1px solid #000000; text-align: left"></p> -->
                           <b>Date:</b> <br><b> {{ $deposit->created_at->toDateString() }}</b>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        </thead>
        <!-- /-header -->

        <!-- content -->
        <tbody>
        <!-- donor info -->
        <tr>
            <td style="padding-bottom: 15px">
                <table  border="0" cellpadding="0" cellspacing="0" >
                    <tr>
                        <td style="width: 360px; vertical-align: top; text-align: left; padding-right: 15px">
                            <p style="margin:0; border-bottom: 1px solid #000000">
                                <b style="padding-right: 15px">First Name:</b>
                                {{ $deposit->donor->firstname }}
                            </p>
                        </td>
                        <td style="vertical-align: top; text-align: left; width:360px">
                            <p style=" margin:0; border-bottom: 1px solid #000000">
                                <b style="padding-right: 15px">Last Name:</b>
                                {{ $deposit->donor->lastname }}
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding-bottom: 15px">
                <table  border="0" cellpadding="0" cellspacing="0" >
                    <tr>
                        <td style=" width: 360px; vertical-align: top; text-align: left; padding-right: 15px;">
                            <p style="margin:0; border-bottom: 1px solid #000000">
                                <b style="padding-right: 15px">Mobile:</b>
                                {{ $deposit->donor->mobile }}
                            </p>
                        </td>
                        <td style="width: 360px; vertical-align: top; text-align: left;">
                            <p style="margin:0; border-bottom: 1px solid #000000">
                                <b style="padding-right: 15px">Email:</b>
                                {{ $deposit->donor->email }}
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        @if(!is_null($deposit->donor->address->address))
        <tr>
            <td style="padding-bottom: 15px">
                <table  border="0" cellpadding="0" cellspacing="0" >
                    <tr>
                        <td style="vertical-align: top; text-align: left; width: 730px">
                            <p style="margin:0;border-bottom: 1px solid #000000">
                                <b style="padding-right: 15px">Address:</b>
                                {{ $deposit->donor->address->address }}
                                {{ $deposit->donor->address->city }}, {{ $deposit->donor->address->state }},
                                {{ $deposit->donor->address->country }}
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        @endif
        <tr>
            <td style="padding-bottom: 15px">
                <table  border="0" cellpadding="0" cellspacing="0" >
                    <tr>
                        <td style="width: 360px; vertical-align: top; text-align: left; padding-right: 15px;">
                            <p style="margin:0; border-bottom: 1px solid #000000">
                                <b style="padding-right: 15px">Deposit In:</b>
                                {{ $deposit->gateway->name }}
                            </p>
                        </td>
                        <td style="vertical-align: top; text-align: left; padding-right: 15px; width: 360px">
                            <p style="margin:0; border-bottom: 1px solid #000000">
                                <b style="padding-right: 15px">Transaction Id:</b>
                                {{ $deposit->trx }}
                            </p>
                        </td>
                        {{-- <td style="vertical-align: top; text-align: left; width: 250px">
                            <p style="margin:0; border-bottom: 1px solid #000000">
                                <b style="padding-right: 15px">Bank Name:</b>
                                {{ $deposit->gateway->name }}
                            </p>
                        </td> --}}
                    </tr>
                </table>
            </td>
        </tr>
        <!-- /-donor info -->

        <!-- ON ACCOUNT OF -->
        <tr>
            <td>
                <table border-collapse: collapse;" border="1" bordercolor="#000000" cellpadding="5" cellspacing="0">
                    <tr>
                        <th style="text-align: left; background-color: #f1f1f1; width:600px">ON ACCOUNT OF</th>
                        <th style="text-align: right; background-color: #f1f1f1; width:120px">Amount-(PKR)</th>
                    </tr>
                    @foreach($deposits as $depo)
                    <tr>
                        <th style="text-align: left">{{ $depo->campaign->short_title }}</th>
                        <td style="text-align: right">{{ getAmount($depo->final_amo) }}</td>
                    </tr>
                    @endforeach
                    <tr>
                        <th style="text-align: right">TOTAL-(PKR)</th>
                        <th style="text-align: right">{{ getAmount($donation_amount) }}</th>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- /-ON ACCOUNT OF -->

        <!-- Notes -->
        <tr>
            <td style="padding-top: 10px">
                <table border="0" cellpadding="0" cellspacing="0">
                    <tr>
                        <td >
                            <img style="width:100px; height:auto;" src="assets/images/stamp.png" alt="Alkhidmat Stamp">
                        </td>
                        <td style=" padding-left: 10px; vertical-align: top">
                            <p style="width:100%; margin: 0; font-size: 13px; text-align: justify;">
                                Tax Exemption under Clause 61(lvxiii) of the 2 Schedule to the income Tax Ordinance 2001<br>
                                Registered NGO under the Societies Registration Act, 1860 RP/4243/L/S/90 dated 20/12/1990<br>
                                Certified NPO with Pakistan Center of Philanthropy (PCP) under Certificate No: PCP-R1/2018/337 Dated 20/02/2018<br>
                                ISO 9001:2015 certified from UKAS and Bureau Veritas under Certificate No: MER20.635/UQ Dated 26/07/2020<br>
                            </p>
                        </td>

                    </tr>
                </table>
            </td>
        </tr>
        <!-- /-Notes -->

        <tr>
            <td>
                <table cellpadding="0" cellspacing="0" border="0">
                    <!-- programs banner -->
                    <tr>
                        <td style="text-align: center; padding-right: 50px; padding-left: 120px;" align="center">
                            <table  border="0" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="text-align: center; vertical-align: top" align="center"></td>
                                    <td style="text-align: center; vertical-align: top" align="center">
                                        <img src="assets/images/Disaster65pxX65px.png" alt="Disaster Management">
                                    </td>
                                    <td style="text-align: center; vertical-align: top" align="center"></td>
                                    <td style="text-align: center; vertical-align: top" align="center">
                                        <img src="assets/images/Health65pxX65px.png" alt="Health Services">
                                    </td>
                                    <td style="text-align: center; vertical-align: top" align="center"></td>
                                    <td style="text-align: center; vertical-align: top" align="center">
                                        <img src="assets/images/Education65pxX65px.png" alt="Education Program">
                                    </td>
                                    <td style="text-align: center; vertical-align: top" align="center"></td>
                                </tr>
                                <tr>
                                    <td style="text-align: center; vertical-align: top" align="center">
                                        <img src="assets/images/CleanWater65pxX65px.png" alt="Clean Water Program">
                                    </td>
                                    <td style="text-align: center; vertical-align: top" align="center"></td>
                                    <td style="text-align: center; vertical-align: top" align="center">
                                        <img src="assets/images/OCP65pxX65px.png" alt="Orphan Care Program">
                                    </td>
                                    <td style="text-align: center; vertical-align: top" align="center"></td>
                                    <td style="text-align: center; vertical-align: top" align="center">
                                        <img src="assets/images/Mawakhat65pxX65px.png" alt="Micro Finance">
                                    </td>
                                    <td style="text-align: center; vertical-align: top" align="center"></td>
                                    <td style="text-align: center; vertical-align: top" align="center">
                                        <img src="assets/images/Community65pxX65px.png" alt="Community Services">
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <!-- /-programs banner -->
                </table>
            </td>
        </tr>
        </tbody>
        <!-- /-content -->

        <!-- footer -->
             <tfoot>
        <tr>
            <td>
                <table style="width: 100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                    <td><hr></td>
                </tr>
                <tr>
                    <td style="font-size: 12px; text-align: center">
                        &reg; 2021 Alkhidmat Foundation Pakistan. All Rights Reserved.
                    </td>
                </tr>
                </table>
            </td>
        </tr>
        </tfoot>
        <hr style=" background-color: #ffffff;height: 1px; border:1px solid #ffffff;">
        <!-- /-footer -->

    </table>
</page>

</body>
</html>
