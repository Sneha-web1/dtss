<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Best Comprehensive Facility Management Solutions Company in India</title>
<meta name="keywords" content="Best Facility Management Solutions in India , integrated facility management services in India" />
   <meta name="title" content="Best Comprehensive Facility Management Solutions Company in India"/>
  <meta name="description" content="Best Comprehensive Facility Management Solutions Company in India, DTSS offers integrated services for healthcare, pharmaceuticals, and commercial spaces with tailored engineering, soft services, and production support." />
<link rel="canonical" href="https://dtss.in/" />
	<?php include 'head.php';?>
</head>
<style>
  .audit-form-alert {
    margin: 0 0 12px;
    color: #721c24;
    background: #f8d7da;
    border: 1px solid #f5c6cb;
    border-radius: 4px;
    padding: 8px;
    text-align: left;
  }
</style>
<body>
	<?php include 'header.php';?>
	<section class="home-banner-area">
  
  <img src="img/home-banner.jpg" alt="transfroming-services-to-solutions"  class="img-fluid mx-auto">
  <div class="facility-audit">
  
    <h3>BOOK A FREE FACILITY AUDIT</h3>
    <form id="form1" data-parsley-validate="parsley" class="form-area contact-form text-right" action="store_facility_audit.php" method="post">
      <?php
        if (session_id() === '') { @session_start(); }
        $auditError = isset($_SESSION['dtss_form_error']) && $_SESSION['dtss_form_error']['source'] === 'home'
          ? $_SESSION['dtss_form_error'] : null;
        $auditValues = isset($_SESSION['dtss_form_values']) ? $_SESSION['dtss_form_values'] : array();
        unset($_SESSION['dtss_form_error'], $_SESSION['dtss_form_values']);
      ?>
      <?php if ($auditError): ?>
        <div class="audit-form-alert" role="alert"><?php echo htmlspecialchars($auditError['message'], ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>
      <input type="hidden" name="form_source" value="home">
          <!-- honeypot: hidden from humans, filled in by bots -->
          <div style="position:absolute;left:-9999px;top:-9999px;" aria-hidden="true">
            <input type="text" name="website_url" tabindex="-1" autocomplete="off">
          </div>

     
      <div class="form-group">
        <input type="text" class="form-control" id="name" name="name" placeholder="NAME*" required value="<?php echo htmlspecialchars(isset($auditValues['name']) ? $auditValues['name'] : '', ENT_QUOTES, 'UTF-8'); ?>">
      </div>
      <div class="form-group">
        <input type="email" class="form-control" id="email" name="email" placeholder="WORK EMAIL*" required value="<?php echo htmlspecialchars(isset($auditValues['email']) ? $auditValues['email'] : '', ENT_QUOTES, 'UTF-8'); ?>">
      </div>
      <div class="form-group">
        <input type="tel" class="form-control" id="phone" name="phone" placeholder="CONTACT NUMBER*" pattern="[0-9+ ()-]{10,15}" data-parsley-pattern="^[+]?[0-9 -]{10,15}$" data-parsley-pattern-message="Please enter a valid 10 to 15 digit contact number" required value="<?php echo htmlspecialchars(isset($auditValues['phone']) ? $auditValues['phone'] : (isset($auditValues['mobile_no']) ? $auditValues['mobile_no'] : ''), ENT_QUOTES, 'UTF-8'); ?>">
      </div>
      <div class="form-group">
        <input type="text" class="form-control" id="organisation" name="organization_name" placeholder="ORGNISATION NAME*" required value="<?php echo htmlspecialchars(isset($auditValues['organisation_name']) ? $auditValues['organisation_name'] : '', ENT_QUOTES, 'UTF-8'); ?>">
      </div>
      <div class="form-group text-left">
        <label style="font-size:12px;line-height:18px;text-transform:none;margin-bottom:6px;"><input type="checkbox" name="privacy_consent" value="yes" required> I accept the <a href="privacy-policy.php" target="_blank" rel="noopener">Privacy Policy</a>.
        </label>
<p class="form-note" style="font-size:11px;line-height:16px;color:#555;text-align:left;margin:0 0 8px;">DTSS uses your details to respond to this request and keeps them up to 24 months.</p>
      </div>
      
      <button type="button" onclick="function_form_submit1();" class="submitbtn">Submit</button>
    </form>
  </div>
  </div>
</section>
<div class="website-counter">
  <ul>
     <li>
      <h3>1500+</h3>
      CLIENTS</li>
    <li>
      <h3>350+</h3>
      mn SQ FT AREA SERVING</li>
    <li>
      <h3>50K+</h3>
      eMPLOYEES</li>
    <!--<li>-->
    <!--  <h3>10</h3>-->
    <!--  rEGIONAL oFFICES</li>-->
    <li>
      <h3>22</h3>
      sbu<span class="text-capitalize">s</span></li>
    <li>
      <h3>27+</h3>
      States</li>
    <li>
      <h3>26+</h3>
      Segments</li>
      <li>
      <h3>3.6/4</h3>
      Client Satisfaction Index</li>
      <li>
      <h3>23+</h3>
      Offices</li>
  </ul>
</div>

<section class="popular-course-area section-gap">
  <div class="custom-container">
    <div class="row justify-content-center section-title">
      <div class="col-lg-12"> 
        <!--<h3 class="background-heading">OUR SOLUTIONS</h3>-->
        <h3 class="background-heading2"><span>INDUSTRIES WE SERVE</span><img alt="industries-we-serve" src="img/shape.svg"></h3>
      </div>
    </div>
    <div class="owl-carousel popuar-course-carusel">
    <div class="single-popular-course">
        <div class="thumb"> <img class="f-img img-fluid mx-auto" alt="manufacturing-management-services" src="img/our-solutions/manufacturing.jpg"  /> </div>
        <div class="details">
          <div class="d-flex justify-content-between mb-10">
            <h4 class="name">Manufacturing</h4>
          </div>
          <p>Support and enhance the process by customising solutions to changing wants and needs by implementing a digitally enabled Integrated Facility Management (IFM) solution.</p>
          <p class="text-right"><a href="manufacturing-solutions.php" aria-label="manufacturing-solutions">Read More </a></p>
        </div>
      </div>
      <div class="single-popular-course">
        <div class="thumb"> <img class="f-img img-fluid mx-auto" alt="pharmaceuticals-management-services" src="img/our-solutions/pharmaceutical.jpg"  /> </div>
        <div class="details">
          <div class="d-flex justify-content-between mb-10">
            <h4 class="name">Pharmaceutical</h4>
          </div>
          <p>Ensuring a safe purposeful, hygienic & cGMP compliant audit ready facility by focusing on implementing USFDA & other compliant  processes.</p>
          <p class="text-right"><a href="pharmaceutical-facility-management.php"  aria-label="pharmaceutical-facility-management">Read More </a></p>
        </div>
      </div>
      <div class="single-popular-course">
        <div class="thumb"> <img class="f-img img-fluid mx-auto" alt="healthcare-management-services" src="img/our-solutions/health-care.jpg"  /> </div>
        <div class="details">
          <div class="d-flex justify-content-between mb-10">
            <h4 class="name">Healthcare</h4>
          </div>
          <p>Providing the best possible patient care service & eradicating hospital acquired infections by implementing functional and efficient Healthcare SOPs. We ensure that all appropriate IFM solutions are deployed ensuring that we provide excellent hospitality</p>
          <!-- <p>Providing patient care & eradicating hospital acquired infections by implementing functional and efficient Healthcare SOPs. We ensure that all appropriate IFM solutions are deployed ensuring that we provide excellent hospitality</p> -->
          <p class="text-right"><a href="healthcare-integrated-facility-management.php" aria-label="healthcare-integrated-facility-management">Read More </a></p>
        </div>
      </div>
      
      <div class="single-popular-course">
        <div class="thumb"> <img class="f-img img-fluid mx-auto" alt="commercial-spaces-services" src="img/our-solutions/commercial-spaces.jpg" a /> </div>
        <div class="details">
          <div class="d-flex justify-content-between mb-10">
            <h4 class="name">Commercial Spaces</h4>
          </div>
          <p>IFM solutions are utilized to provide high-performance Workspaces that deliver efficient and effective work environment</p>
          <p class="text-right"><a href="commercial-facility-management-services.php" aria-label="commercial-facility-management">Read More </a></p>
        </div>
      </div>

      <div class="single-popular-course">
        <div class="thumb"><img alt="data-centre-management-servicses" class="f-img img-fluid mx-auto" src="img/our-solutions/data-centers-img.jpg" /></div>
        <div class="details">
          <div class="d-flex justify-content-between mb-10">
            <h4 class="name">Data Centers</h4>
          </div>
          <p>We provide reliable and responsive IFM solutions which is tailormade to keep your data center facility working at nearly 99.99% Uptime. </p>
          <p class="text-right"><a href="data-centre-management-services.php" aria-label="data-centre-management-services">Read More </a></p>
        </div>
      </div>

      <div class="single-popular-course">
        <div class="thumb"><img alt="residential-spaces-management-services" class="f-img img-fluid mx-auto" src="img/our-solutions/residential.jpg" /></div>
        <div class="details">
          <div class="d-flex justify-content-between mb-10">
            <h4 class="name">Residential Spaces</h4>
          </div>
          <p>Assuring clean & smart living spaces for your family by executing a bespoke IFM solution for your residential complex.</p>
          <p class="text-right"><a href="residential-facility-management.php" aria-label="residential-facility-management">Read More </a></p>
        </div>
      </div>

       <div class="single-popular-course">
        <div class="thumb"><img alt="education-management-services" class="f-img img-fluid mx-auto" src="img/our-solutions/education.jpg" /></div>
        <div class="details">
          <div class="d-flex justify-content-between mb-10">
            <h4 class="name">Education</h4>
          </div>
          <p>Enabling a safe, comfortable, and hygienic environment for your educational institutions by providing world class IFM solutions that assures efficient learning.</p>
          <p class="text-right"><a href="education-services.php" aria-label="education-services">Read More </a></p>
        </div>
      </div>
      
    </div>
  </div>
</section>


<h3 class="background-heading2"><span>OUR Services</span><img alt="" src="img/shape.svg"></h3>
<div class="our-services">
  <ul>
    <li><i><img src="img/our-services/engineering-services.png" alt="engineering-services"></i>
      <h3>Engineering Services</h3>
    </li>
    <li><i><img src="img/our-services/soft-services.png" alt="soft-services"></i>
      <h3>Soft Services</h3>
    </li>
    <li><i><img src="img/our-services/business-support.png" alt="business-support"></i>
      <h3>Business Support</h3>
    </li>
    <li><i><img src="img/our-services/production-services.png" alt="production-support"></i>
      <h3>Production support</h3>
    </li>
    <li><i><img src="img/our-services/horticultre-services.png" alt="horticulture-services"></i>
      <h3>Horticulture Services</h3>
    </li>
    <li><i><img src="img/our-services/pest-control.png" alt="pest-control-services"></i>
      <h3>Pest CONTROL Services</h3>
    </li>
    <li><i><img src="img/our-services/hospitality-service.png" alt="hospitality-services"></i>
      <h3>Hospitality Services</h3>
    </li>
    <li><i><img src="img/our-services/pharmaceutical-services.png" alt="pharmaceutical-services"></i>
      <h3>pharmaceutical Services</h3>
    </li>
    <li><i><img src="img/our-services/floor-care-services.png" alt="floor-care-services"></i>
      <h3>Floor Care Services</h3>
    </li>
    <li><i><img src="img/our-services/laundry-management.png" alt="laundry-management"></i>
      <h3>Laundry Management</h3>
    </li>
    <li><i><img src="img/our-services/payroll-services.png" alt="payroll-services"></i>
      <h3>Payroll Services</h3>
    </li>
  </ul>
</div>

<section class="testimonials-area section-gap">
  <div class="custom-container"> 
    
    <!--<h3 class="background-heading">CLIENT TESTIMONIALS</h3>-->
    
    <h3 class="background-heading2"><span>CLIENT TESTIMONIALS</span><img alt="client-testimonials" src="img/shape.svg"></h3>
    <div class="testi-slider owl-carousel" data-slider-id="1">
      <div class="row align-items-center">
        <div class="col-lg-12">
          <div class="item">
            <div class="testi-item">
              <h4>JPMorgan Chase & Co.</h4>
              <p class="sub-heading">Hydrabad</p>
              <img alt="" src="img/quote.png" alt="quote" />
              <div class="mt-40 text">
                <p> I would like to appreciate your effort and dedication towards the compliance part advancing to score 100% on the preliminary audit. We expect the same spirit to maintain and continue for all time to come. </p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row align-items-center">
        <div class="col-lg-12">
          <div class="item">
            <div class="testi-item">
              <h4>Boardcom</h4>
              <p class="sub-heading">Pune</p>
              <img alt="" src="img/quote.png" alt="quote" />
              <div class="mt-40 text">
                <p> We wholeheartedly appreciate all the efforts put up by Ajit Garad and Ramesh for the fantastic support given for the important activity. They are the true gems of the team. </p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row align-items-center">
        <div class="col-lg-12">
          <div class="item">
            <div class="testi-item">
              <h4>Medica</h4>
              <p class="sub-heading">Kolkata</p>
              <img alt="" src="img/quote.png" alt="quote" />
              <div class="mt-10 text">
                  
                  <br>
                <p> Housekeeping staff is doing the best job in this crisis and we are sure that with these efforts, we will beat COVID-19!<br>
                  Thanks for your support. </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="video-area">
  <div class="custom-container">
    <div class="row align-items-center">
      <div class="col-lg-12"> 
        
        <!--<h3 class="background-heading">CASE STUDIES</h3>-->
        
        <h3 class="background-heading2"><span>CASE STUDIES</span><img alt="case-studies" src="img/shape.svg"></h3>
      </div>
      <div class="col-md-12 video-left">
        <div class="owl-carousel video-carousel">
          <div class="single-video">
            <div class="video-part col-md-10 mx-auto"> <img class="img-fluid" src="img/new-case-study1.jpg" alt="transforming-services-in-a-large-multilocation-co-working-space"> </div>
            <div class="row mt-20">
              <!-- <div class="col-md-10 mx-auto text-center"> Transforming Fm Services In A Large Multilocation Co-working Space </div> -->
            </div>
          </div>
           <div class="single-video">
            <div class="video-part col-md-10 mx-auto"> <img class="img-fluid" src="img/new-case-study2.jpg" alt="transfroming-ifm-services-in-an-it-client"> </div>
            <div class="row mt-20">
              <!-- <div class="col-md-10 mx-auto text-center"> Transforming fm services in an it client</div> -->
            </div>
          </div>
          <div class="single-video">
            <div class="video-part col-md-10 mx-auto"> <img class="img-fluid" src="img/new-case-study3.jpg" alt="transfroming-ifm-services-in-a-large-multilocation-it-client"> </div>
            <div class="row mt-20">
             <!--  <div class="col-md-10 mx-auto text-center">Transforming fm services in a large multilocation it client</div> -->
            </div>
          </div>
          <div class="single-video">
            <div class="video-part col-md-10 mx-auto"> <img class="img-fluid" src="img/new-case-study4.jpg" alt="transforming-ifm services-at-an-it-client"> </div>
            <div class="row mt-20">
             <!--  <div class="col-md-10 mx-auto text-center">Transforming fm services at an it client</div> -->
            </div>
          </div>
          <div class="single-video">
            <div class="video-part col-md-10 mx-auto"> <img class="img-fluid" src="img/manufacturing case-study1.jpg" alt="ifm-solution-for-multinational-pharma-manufacturing-site-in-maharashtra"> </div>
            <div class="row mt-20">
              <!-- <div class="col-md-10 mx-auto text-center"> IFM solution for a Multinational Pharma Manufacturing site in Maharashtra (Site Details) </div> -->
            </div>
          </div>
          <!-- <div class="single-video">
            <div class="video-part col-md-10 mx-auto"> <img class="img-fluid" src="img/education-case-study.jpg" alt=""> </div>
            <div class="row mt-20">
              <div class="col-md-10 mx-auto text-center">IFM solution for a Multinational Pharma Manufacturing site in Maharashtra (IFM Solution) </div>
            </div>
          </div> -->
        </div>
      </div>
    </div>
  </div>
</section>

<div class="section-gap">
    <div class="custom-container"><!--<h3 class="background-heading">OUR CLIENTS</h3>-->
        <h3 class="background-heading2"><span>OUR CLIENTS</span><img alt="" src="img/shape.svg" /></h3>

        <div class="custom-container">
            <div class="ourclient">
                <div class="owl-carousel our-clientsSlider">
                    <div class="single-popular-course">
                      <h3 class="orgheading">IT/ITES</h3>

                      <div class="thumb"><img alt="our-clients-of-it" class="f-img img-fluid mx-auto" src="img/our-clients/it_logo_slide.jpg"/>
                      </div>
                    </div>

                    <div class="single-popular-course">
                    <h3 class="orgheading">MANUFACTURING</h3>

                    <div class="thumb"><img alt="our-clients-of-manufacturing-management" class="f-img img-fluid mx-auto" src="img/our-clients/manufacture_logo_slide.png" /></div>
                    </div>

                    <div class="single-popular-course">
                    <h3 class="orgheading">HEALTHCARE</h3>

                    <div class="thumb"><img alt="our-clients-of-healthcare-management" class="f-img img-fluid mx-auto" src="img/our-clients/health_logo_slide.png" /></div>
                    </div>

                    <div class="single-popular-course">
                    <h3 class="orgheading">PHARMACEUTICAL</h3>

                    <div class="thumb"><img alt="our-clients-of-pharmaceutical-management" class="f-img img-fluid mx-auto" src="img/our-clients/pharma_logo_slide.jpg" /></div>
                    </div>

                    <div class="single-popular-course">
                    <h3 class="orgheading">COMMERCIAL SPACES</h3>

                    <div class="thumb"><img alt="our-clients-commercial-spaces-management" class="f-img img-fluid mx-auto" src="img/our-clients/comm_logo_slide.jpg" /></div>
                    </div>

                    <div class="single-popular-course">
                    <h3 class="orgheading">HOSPITALITY</h3>

                    <div class="thumb"><img alt="our-clients-of-hospitality-management" class="f-img img-fluid mx-auto" src="img/our-clients/hotel_logo_slide.jpg" /></div>
                    </div>

                    <div class="single-popular-course">
                    <h3 class="orgheading">DATA CENTERS</h3>

                    <div class="thumb"><img alt="our-clients-of-data-centre-management" class="f-img img-fluid mx-auto" src="img/our-clients/data_logo_slide.jpg" /></div>
                    </div>

                    <div class="single-popular-course">
                    <h3 class="orgheading">EDUCATIONAL&nbsp;</h3>

                    <div class="thumb"><img alt="our-clients-of-educational-management" class="f-img img-fluid mx-auto" src="img/our-clients/edu_logo_slide.jpg" /></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <?php include 'footer.php';?>

        <?php include 'footer-link.php';?>

</body>
</html>