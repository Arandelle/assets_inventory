<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>{{ $employee->fullname }} - Profile JPSC Group Holding Inc.</title>
    <link rel="icon" href="{{ asset('./assets/brand/jpsc-logo.png') }}" type="image/png">
    <style>
        /* ----------- PRINT STYLES ----------- */
        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm;
            }

            #branding_icon {
                position: absolute;
                top: 10px;        /* distance from top edge */
                left: 50%;        /* center horizontally */
                transform: translateX(-180%);
                width: 40px;
                height: auto;
            }

            body {
                margin: 0;
                font-family: "Arial", sans-serif;
                color: #000;
                background: #fff !important;
                font-size: 11px;
            }

            .no-print {
                display: none !important;
            }

            .printable_area {
                width: 100%;
                padding: 0;
                margin: 0;
            }

            .header > h4 {
                font-weight: bold;
                text-transform: uppercase;
                font-size: 14px;
                text-align: center;
                margin: 0 0 8px 0;
            }

            .section {
                margin-bottom: 8px;
            }

            .section h4.title_heading {
                font-size: 10px !important;
                margin: 2px 0;
            }

            .section strong {
                display: inline-block;
                margin-top: 5px;
                font-size: 11px;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 8px;
                page-break-inside: auto;
            }

            th, td {
                border: 1px solid #000;
                padding: 5px 6px;
                font-size: 11px;
                text-align: left;
                vertical-align: top;
            }

            th {
                background-color: #f2f2f2;
                font-weight: bold;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

        }

        /* ----------- SCREEN STYLES ----------- */
        body {
            font-family: "Arial", sans-serif;
            background: #fafafa;
            color: #000;
            margin: 0;
            font-size: 11px;
        }

        #branding_icon{
            width: 60px; /* Adjust as needed */
            height: auto;
            position:absolute;
            top: 45px;       /* distance from top of section */
            left: 40%;    /* center horizontally */
        }

        .printable_area {
            width: 100%;
            max-width: 210mm;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
        }

        .header > h4 {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 16px;
            text-align: center;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px 8px;
            font-size: 11px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .section_header_print h5{
            font-size: 11px;
            text-align:center;
            line-height: 0.5;
        }

         .section_header_print h4{
            font-size: 11px;
            font-weight:bold;
            text-align:center;
        }
    </style>
    
</head>
<body>

    <div class="section_container">
          <div class="printable_area">
       

        <div class="section_header_print">
            <img id="branding_icon" src = {{ asset('../assets/brand/jpsc-logo.png') }} />
            <h4>JPSC GROUP HOLDINGS INC.</h4>
            <h5>9th floor Century Spire Tower, General Luna st.</h5>
            <h5>Barangay Poblacion Makati city</h5>
            <h5>Office No: (02) 5310-5608<h5>
        </div>

        <br>

         <div class="header">
            <h4>Employee Information</h4>
        </div>

        <div class="section">
            <h4 class="title_heading">Name: {{ $employee->fullname }}</h4>
            <h4 class="title_heading">ID: {{ $employee->employee_id }}</h4> 
            <h4 class="title_heading">Office: {{ $employee->office_designation->office_name }}</h4> 
        </div>
        
        <div class="section">
            <table>
                <tr>
                    <th>ITEM NAME</th>
                    <th>ITEM VALUE</th>
                    <th>PROPERTY TAG NO.</th>
                </tr>
                @foreach($employee_deployed_profile as $item)
                <tr>
                    <td>{{ $item->item_name }}</td>
                    <td>{{ $item->item_value == 0 ? 'Inclusion' : '₱ ' . number_format($item->item_value, 2) }}</td>
                    <td>{{ $item->property_tag_no == null ? 'No data' : $item->property_tag_no }}</td>
                </tr>
                @endforeach
            </table> 
        </div>
        <br>
        <div class="section">
            <h4 class="title_heading">Total deployed item: ₱{{ number_format($employee_deployed_total, 2) }}</h4> 
        </div>

         <div class="section-signing">
            <table>
                <thead>
                 <tr>
                    <th>RECEIVED BY:</th>
                    <th>ACKNOWLEDGED BY:</th>
                    <th>AUTHORIZED BY:</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="sign_box" style="padding:15px;"></td>
                    <td class="sign_box" style="padding:15px;"></td>
                    <td class="sign_box" style="padding:15px;"></td>
                </tr>
            </tbody>
            </table> 
        </div>


    </div>
    </div>

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
