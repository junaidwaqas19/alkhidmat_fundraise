<!DOCTYPE html>
<html>
<head>
    <title>Donation Slip</title>
    <meta charset="utf-8">
    <link rel="shortcut icon" href="assets/images/logoIcon/favicon.png" type="image/x-icon">
    <style>
        page[size="A4"] {
            width: 21cm;
            height: 29.7cm;
        }
        @page {
            size: 21cm 29.7cm;
            margin: 7mm 6mm 7mm 6mm;
        }
        page {
            background: white;
            display: block;
            margin: 0 auto;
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
                        <td style="text-align: left">

                                <img style="border: 0; width:150px; height: auto; margin: 10px" src="assets/images/Alkhidmat_Foundation_Pakistan-logo.png" alt="Alkhidmat Foundation Pakistan">

                        </td>
                        <!-- /-logo -->
                        <td style="vertical-align: middle; text-align: right;width:100px;">

                                <img style="border: 0; width:150px; height: auto; margin: 10px 10px 0 10px" src="assets/images/bureau-veritas-logo.jpg" alt="Bureau veritas">

                            <b>Donor Copy</b><br/>
                            <b>Date:</b> {{ $generalDonationTransaction->created_at->toDateString() }}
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
                            <table border="0" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="width: 360px; vertical-align: top; text-align: left; padding-right: 15px">
                                        <p style="margin:0; border-bottom: 1px solid #000000">
                                            <b style="padding-right: 15px">First Name:</b>
                                            {{ $generalDonationTransaction->first_name }}
                                        </p>
                                    </td>
                                    <td style="width: 360px; vertical-align: top; text-align: left;">
                                        <p style="margin:0; border-bottom: 1px solid #000000">
                                            <b style="padding-right: 15px">Last Name:</b>
                                            {{ $generalDonationTransaction->last_name }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding-bottom: 15px">
                            <table border="0" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="width: 360px; vertical-align: top; text-align: left; padding-right: 15px;">
                                        <p style="margin:0; border-bottom: 1px solid #000000">
                                            <b style="padding-right: 15px">Mobile:</b>
                                            {{ $generalDonationTransaction->phone }}
                                        </p>
                                    </td>
                                    <td style="width: 360px; vertical-align: top; text-align: left;">
                                        <p style="margin:0; border-bottom: 1px solid #000000">
                                            <b style="padding-right: 15px">Email:</b>
                                            {{ $generalDonationTransaction->email }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    @if(!is_null($generalDonationTransaction->address))
                        <tr>
                            <td style="padding-bottom: 15px">
                                <table border="0" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td style="width: 730px; vertical-align: top; text-align: left; ">
                                            <p style="margin:0; border-bottom: 1px solid #000000">
                                                <b style="padding-right: 15px">Address:</b>
                                                {{ $generalDonationTransaction->address }}
                                                {{ $generalDonationTransaction->city }},
                                                {{ $generalDonationTransaction->country }}
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endif
                    <tr>
                        <td style="padding-bottom: 15px">
                            <table border="0" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="width: 360px; vertical-align: top; text-align: left; padding-right: 15px;">
                                        <p style="margin:0; border-bottom: 1px solid #000000">
                                            <b style="padding-right: 15px">Transaction Id:</b>
                                            {{ $generalDonationTransaction->order_id }}
                                        </p>
                                    </td>
                                    <td style="width: 360px; vertical-align: top; text-align: left;">
                                        <p style="margin:0; border-bottom: 1px solid #000000">
                                            <b style="padding-right: 15px">Bank Name:</b>
                                            MCB
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <!-- /-donor info -->
                    <tr>
                        <td>
                            <!-- ON ACCOUNT OF -->
                        {!! $purpose !!}
                        <!-- /-ON ACCOUNT OF -->
                        </td>
                    </tr>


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
