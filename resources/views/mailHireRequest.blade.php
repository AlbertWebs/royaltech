<!doctype html>
<html>
  <head>
    @include('partials.fonts')
    <meta name="viewport" content="width=device-width">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>New Laptop Hire Request</title>
    <style>
    @media only screen and (max-width: 620px) {
      table[class=body] h1 {
        font-size: 28px !important;
        margin-bottom: 10px !important;
      }
      table[class=body] p,
      table[class=body] ul,
      table[class=body] ol,
      table[class=body] td,
      table[class=body] span,
      table[class=body] a {
        font-size: 16px !important;
      }
      table[class=body] .wrapper,
      table[class=body] .article {
        padding: 10px !important;
      }
      table[class=body] .content {
        padding: 0 !important;
      }
      table[class=body] .container {
        padding: 0 !important;
        width: 100% !important;
      }
      table[class=body] .main {
        border-left-width: 0 !important;
        border-radius: 0 !important;
        border-right-width: 0 !important;
      }
    }
    @media all {
      .ExternalClass {
        width: 100%;
      }
      .ExternalClass,
      .ExternalClass p,
      .ExternalClass span,
      .ExternalClass font,
      .ExternalClass td,
      .ExternalClass div {
        line-height: 100%;
      }
    }
    </style>
  </head>
  <body class="" style="background-color: #f6f6f6; font-family: 'Montserrat', sans-serif; -webkit-font-smoothing: antialiased; font-size: 14px; line-height: 1.6; margin: 0; padding: 0; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%;">
    <table border="0" cellpadding="0" cellspacing="0" class="body" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%; background-color: #f6f6f6;">
      <tr>
        <td style="font-family: 'Montserrat', sans-serif; font-size: 14px; vertical-align: top;">&nbsp;</td>
        <td class="container" style="font-family: 'Montserrat', sans-serif; font-size: 14px; vertical-align: top; display: block; Margin: 0 auto; max-width: 600px; padding: 10px; width: 600px;">
          <div class="content" style="box-sizing: border-box; display: block; Margin: 0 auto; max-width: 600px; padding: 10px;">

            <span class="preheader" style="color: transparent; display: none; height: 0; max-height: 0; max-width: 0; opacity: 0; overflow: hidden; mso-hide: all; visibility: hidden; width: 0;">New equipment hire request received</span>
            <table class="main" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%; background: #ffffff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">

              <tr>
                <td class="wrapper" style="font-family: 'Montserrat', sans-serif; font-size: 14px; vertical-align: top; box-sizing: border-box; padding: 30px;">
                  <table border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;">
                    <tr>
                      <td style="font-family: 'Montserrat', sans-serif; font-size: 14px; vertical-align: top;">
                        <h1 style="color: #333333; font-family: 'Montserrat', sans-serif; font-weight: 600; line-height: 1.2; margin: 0 0 20px; font-size: 24px;">New Equipment Hire Request</h1>
                        
                        <p style="font-family: 'Montserrat', sans-serif; font-size: 14px; font-weight: normal; margin: 0 0 20px; color: #555555;">You have received a new equipment hire request. Please review the details below:</p>

                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%; margin: 20px 0;">
                          <tr>
                            <td style="font-family: 'Montserrat', sans-serif; font-size: 14px; vertical-align: top; padding: 12px 0; border-bottom: 1px solid #eeeeee;">
                              <strong style="color: #333333; display: inline-block; min-width: 140px;">Customer Name:</strong>
                              <span style="color: #555555;">{{ $name ?? 'Not provided' }}</span>
                            </td>
                          </tr>
                          <tr>
                            <td style="font-family: 'Montserrat', sans-serif; font-size: 14px; vertical-align: top; padding: 12px 0; border-bottom: 1px solid #eeeeee;">
                              <strong style="color: #333333; display: inline-block; min-width: 140px;">Contact Phone:</strong>
                              <span style="color: #555555;">{{ $phone ?? 'Not provided' }}</span>
                            </td>
                          </tr>
                          <tr>
                            <td style="font-family: 'Montserrat', sans-serif; font-size: 14px; vertical-align: top; padding: 12px 0; border-bottom: 1px solid #eeeeee;">
                              <strong style="color: #333333; display: inline-block; min-width: 140px;">Requested Date:</strong>
                              <span style="color: #555555;">{{ $pickup_date ?? 'Not provided' }}</span>
                            </td>
                          </tr>
                          <tr>
                            <td style="font-family: 'Montserrat', sans-serif; font-size: 14px; vertical-align: top; padding: 12px 0; border-bottom: 1px solid #eeeeee;">
                              <strong style="color: #333333; display: inline-block; min-width: 140px;">Quantity:</strong>
                              <span style="color: #555555;">{{ $number_of_laptops ?? 0 }} unit(s)</span>
                            </td>
                          </tr>
                          <tr>
                            <td style="font-family: 'Montserrat', sans-serif; font-size: 14px; vertical-align: top; padding: 12px 0;">
                              <strong style="color: #333333; display: block; margin-bottom: 8px;">Equipment Specifications:</strong>
                              <div style="background-color: #f8f9fa; padding: 15px; border-radius: 4px; color: #555555; line-height: 1.6;">{!! $desired_specs ?? 'Not provided' !!}</div>
                            </td>
                          </tr>
                        </table>

                        <p style="font-family: 'Montserrat', sans-serif; font-size: 14px; font-weight: normal; margin: 25px 0 15px; color: #555555;">Please respond to this request at your earliest convenience. You can reply directly to this message to contact the customer.</p>

                        <p style="font-family: 'Montserrat', sans-serif; font-size: 13px; font-weight: normal; margin: 20px 0 0; color: #999999; font-style: italic;">This is an automated notification from {{ config('app.name') }}.</p>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>

            </table>

            <div class="footer" style="clear: both; Margin-top: 20px; text-align: center; width: 100%;">
              <table border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;">
                <tr>
                  <td class="content-block" style="font-family: 'Montserrat', sans-serif; vertical-align: top; padding-bottom: 10px; padding-top: 10px; font-size: 12px; color: #999999; text-align: center;">
                    <span class="apple-link" style="color: #999999; font-size: 12px; text-align: center;">{{ config('app.name') }}</span>
                  </td>
                </tr>
              </table>
            </div>

          </div>
        </td>
        <td style="font-family: 'Montserrat', sans-serif; font-size: 14px; vertical-align: top;">&nbsp;</td>
      </tr>
    </table>
  </body>
</html>
