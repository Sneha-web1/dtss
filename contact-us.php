<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact Us | Duster Total Solutions Services (DTSS)</title>
  <meta name="keywords" content="" />
  <meta name="title" content="Contact Us | Duster Total Solutions Services (DTSS)"/>
  <meta name="description" content="Get in touch with DTSS for facility management enquiries, or contact our Grievance Officer about your personal data under the DPDP Act, 2023." />
  <link rel="canonical" href="https://dtss.in/contact-us" />
  <?php include 'head.php';?>
  <style>
    .contact-form label { display: block; margin-bottom: 6px; }
    .contact-form .inline-field { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; }
    .contact-form .inline-field label { margin: 0; white-space: nowrap; min-width: 120px; }
    .contact-form .inline-field select.form-control {
      flex: 1; width: auto; height: 50px; margin: 0; float: none;
      padding: 0 40px 0 15px; line-height: 50px;
    }
    .contact-form .inline-field .nice-select {
      flex: 1; float: none; width: auto; height: 50px; line-height: 48px;
      margin: 0; padding: 0 40px 0 15px; display: block;
    }
    .contact-form .inline-field .nice-select .current { display: block; line-height: 48px; }
    .contact-form .inline-field .nice-select:after { margin-top: -3px; }
    .contact-form .consent-label { display: flex; align-items: flex-start; gap: 10px; font-size: 15px; line-height: 1.5; cursor: pointer; }
    .contact-form .consent-label input[type="checkbox"] { margin-top: 4px; flex-shrink: 0; width: auto; height: auto; }

    @media (max-width: 576px) {
      .contact-form .inline-field { flex-direction: column; align-items: stretch; gap: 6px; }
    }
  </style>
</head>
<body>
  <?php include 'header.php';?>

  <section class="inner-banner-area"> <img alt="contact-us-banner" src="img/about-us-banner.jpg" class="img-fluid mx-auto">
    <div class="innerpageheading">
      <h2>Contact Us</h2>
    </div>
  </section>

  <section class="breadcrums">
    <div class="custom-container">
      <div class="link-nav">
        <span class="box">
          <a href="index.php" aria-label="home"><i class="fa fa-home"></i></a>
          <i class="ti-arrow-right"></i>
          <a href="#">Contact Us</a>
        </span>
        <span style="float: right;"><a>Contact Us: +91 90049 96868</a></span>
      </div>
    </div>
  </section>

  <!-- ================ Start contact-page Area ================= -->
  <section class="contact-page-area section-gap">
    <div class="container">
      <div class="row">

        <div class="col-lg-6">
          <h3 class="mb-3">Send Us a Message</h3>
          <form class="form-area contact-form" id="contactUsForm" action="mail.php" method="post">
            <input type="hidden" name="return_to" value="contact-us.php">
            <!-- honeypot: hidden from humans, filled in by bots -->
            <div style="position:absolute;left:-9999px;top:-9999px;" aria-hidden="true">
              <input type="text" name="website_url" tabindex="-1" autocomplete="off">
            </div>

            <div class="row">
              <div class="col-lg-12">
                <div class="form-group">
                  <label for="contactName">Name</label>
                  <input id="contactName" name="name" placeholder="Enter your name" class="common-input mb-20 form-control" required type="text">

                  <label for="contactEmail">Email address</label>
                  <input id="contactEmail" name="email" placeholder="Enter email address" pattern="[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{1,63}$" class="common-input mb-20 form-control" required type="email">

                  <label for="contactSubject">Subject</label>
                  <input id="contactSubject" name="subject" placeholder="Enter subject" class="common-input mb-20 form-control" required type="text">

                  <div class="inline-field">
                    <label for="requestType">Request type</label>
                    <select name="request_type" id="requestType" class="form-control">
                      <option value="general">General enquiry</option>
                      <option value="privacy_grievance">Personal data grievance</option>
                    </select>
                  </div>
                </div>

                <div class="form-group">
                  <label for="contactMessage">Message</label>
                  <textarea id="contactMessage" class="common-textarea form-control" name="message" placeholder="Enter your message" required></textarea>
                </div>


                <div class="form-group">
                  <label class="consent-label" style="font-size:12px;line-height:18px;text-transform:none;margin-bottom:6px;">
                    <input type="checkbox" name="privacy_consent" value="yes" required> <span>I accept the <a href="privacy-policy.php" target="_blank" rel="noopener">Privacy Policy</a>.</span>
                  </label>
<p class="form-note" style="font-size:11px;line-height:16px;color:#555;text-align:left;margin:0 0 8px;">DTSS uses your details to handle this request and keeps them up to 24 months (grievances: 3 years after closure).</p>
                </div>

                <div class="alert-msg" style="text-align: left;"></div>
                <button class="btn" type="submit">Send Message</button>
              </div>
            </div>
          </form>
        </div>

        <div class="col-lg-6 d-flex flex-column address-wrap">
          <h3 class="mb-3">Corporate Office</h3>
          <p>
            Dusters Total Solutions Services Pvt. Ltd.<br>
            #332/1, Corporate Miller, 3rd floor,<br>
            Thimmaiah Road, Vasanth Nagar,<br>
            Bengaluru - 560052
          </p>
          <p>
            <i class="fa fa-phone pr-2" aria-hidden="true"></i> <a href="tel:+919004996868">+91 9004996868</a><br>
            <i class="fa fa-envelope pr-2" aria-hidden="true"></i> <a href="mailto:contactus@dtss.in">contactus@dtss.in</a>
          </p>

          <h3 class="mb-3 mt-4">Privacy and Grievance Officer</h3>
          <p>
            For questions about how your personal data is processed, or to request access, correction or deletion, select “Personal data grievance” in the form or contact the Grievance Officer directly. Each web submission receives a reference and is recorded for follow-up. DTSS aims to acknowledge and respond within one month.
          </p>
          <div style="background:#f6f7fb;border-left:4px solid #f0a500;padding:20px 24px;margin-top:10px;line-height:1.9;">
            <strong>Grievance Officer</strong><br>
            Dusters Total Solutions Services Pvt. Ltd. (operating as DTSS)<br>
            Corporate Office, #332/1, Corporate Miller, 3rd floor, Thimmaiah Road, Vasanth Nagar, Bengaluru - 560052<br>
            Email: <a href="mailto:contactus@dtss.in">contactus@dtss.in</a><br>
            Availability: Monday to Saturday, 10:00 AM - 6:00 PM IST
          </div>
        </div>

      </div>
    </div>
  </section>
  <!-- ================ End contact-page Area ================= -->

  <?php include 'footer.php';?>
  <?php include 'footer-link.php';?>

</body>
</html>
