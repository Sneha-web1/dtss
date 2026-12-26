<!-- ================ Start Header Area ================= -->
<?php
  if (session_id() === '') { @session_start(); }
  $auditPopupError = isset($_SESSION['dtss_form_error']) && $_SESSION['dtss_form_error']['source'] === 'popup'
    ? $_SESSION['dtss_form_error'] : null;
  $auditPopupValues = isset($_SESSION['dtss_form_values']) ? $_SESSION['dtss_form_values'] : array();
?>
  <a class="book-free-facility" href="#" aria-label="book-free-facility">
  <img src="img/book-free-facility-audit.png" alt="" class="img-fluid" />
  </a>
  <div class="top-section">
   <div class="container">
     <div class="row">
       <div class="col-lg-7 col-md-7 cont-details">
         <a href="tel:090-04996868" aria-label="telephone" ><i class="fa fa-phone pr-2"></i>+91 9004996868</a> &nbsp;&nbsp; 
         <!--<a href="tel:080-76464444"></i>/+91 8076464444</a>-->
         <!--<a href="tel:080-76465555"></i>/+91 8076465555</a>-->
         <a class="pr-4" href="mailto:contactus@dtss.in" aria-label="mail"><i class="fa fa-envelope"></i> contactus@dtss.in</a>
       </div>

       <?php if ($auditPopupError): ?>
       <script>
       document.addEventListener('DOMContentLoaded', function () {
         if (window.jQuery) {
           jQuery('#exampleModal').modal('show');
         }
       });
       </script>
       <?php endif; ?>
        <div class="col-lg-5 col-md-5">
        <div class="top-social">
          <a href="https://www.linkedin.com/company/dusters-total-solution-services-private-limited" aria-label="linkedin"><i class="fa fa-linkedin"></i></a>
          <a href="https://www.facebook.com/DustersTotalSolutionsServices"><i class="fa fa-facebook" aria-label="facebook"></i></a>
          <a href="https://www.instagram.com/dusterstotalsolutionsservices/"><i class="fa fa-instagram" aria-label="instagram"></i></a>
          <a href="https://twitter.com/dtss_india" aria-label="twitter"><i class="fa fa-twitter"></i></a>
        </div>
        </div>
     </div>
   </div> 
  </div>
  <header class="default-header">
    <nav class="navbar navbar-expand-lg  navbar-light">
      <div class="custom-container">
        <!-- <a class="navbar-brand logo" href="https://dtss.in" aria-label="brand-logo"> -->
        <a class="navbar-brand logo" href="index.php" aria-label="brand-logo">
          <img src="img/logo.png" alt="dtss-company-logo" />
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="lnr lnr-menu"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end align-items-center" id="navbarSupportedContent">
          <ul class="navbar-nav">
           <li class="dropdown">
              <a class="dropdown-toggle" href="#" data-toggle="dropdown" aria-label="Industries-We-Serve-Dropdown">Industries We Serve</a>
                  <div class="dropdown-menu">
               <a class="dropdown-item" href="manufacturing-solutions" aria-label="manufacturing"> Manufacturing </a>
                <a class="dropdown-item" href="pharmaceutical-facility-management" aria-label="pharmaceutical-facility-management"> Pharmaceutical </a>
                <a class="dropdown-item" href="healthcare-integrated-facility-management" aria-label="healthcare-integrated-facility-management"> Healthcare </a>
                <a class="dropdown-item" href="commercial-facility-management-services" aria-label="Commercial-Spaces"> Commercial Spaces </a>
                <a class="dropdown-item" href="data-centre-management-services" aria-label="data-centre-management-services"> Data Centres </a>
                <a class="dropdown-item" href="residential-facility-management" aria-label="residential-facility-management"> Residential Spaces </a>
                <a class="dropdown-item" href="education-services" aria-label="education-services"> Education </a>
  </div>
</li>

<li class="dropdown">
             <a class="dropdown-toggle" href="#" data-toggle="dropdown" aria-label="Our-Solutions-dropdown">Our Solutions</a>
  <div class="dropdown-menu">
    <a class="dropdown-item" href="engineering-services" aria-label="Engineering-Services-Page">Engineering Services</a>
    <a class="dropdown-item" href="soft_services" aria-label="Soft-Services-Page">Soft Services</a>
    <a class="dropdown-item" href="business-support-services" aria-label="Business-Support-Services-Page">Business Support Services</a>
    <a class="dropdown-item" href="production-support-services" aria-label="Production-Support-Services-Page">Production Support Services</a>
    <a class="dropdown-item" href="horticulture_services" aria-label="Horticulture-Services-Page">Horticulture Services</a>
    <a class="dropdown-item" href="hospitality_services" aria-label="Hospitality-Services-Page">Hospitality Services</a>
    <a class="dropdown-item" href="pharma_solutions" aria-label="Pharma-Solutions-Page">Pharma Solutions</a>
  
                <!--<a class="dropdown-item" href="specialized_services">Specialized Services</a>
                <a class="dropdown-item" href="#">Laundry Management</a>
                <a class="dropdown-item" href="#">Payroll Services</a>-->
              </div>
            </li>

            <li class="dropdown">
              <a class="dropdown-toggle" href="about-us.php" data-toggle="dropdown">About Us</a>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="about-us.php">DTSS Overview</a>
                <a class="dropdown-item" href="SIS_group_overview.php">SIS Group - Overview</a>
                
                <!-- Submenu parent -->
                <div class="dropdown-submenu">
                  <a class="dropdown-item" style="cursor:pointer !important;">DTSS Policy</a>
                  <div class="dropdown-menu">
                    <a class="dropdown-item" href="Posh-Policy.pdf" download="Posh-Policy.pdf">Posh Policy</a>

                    
                  </div>
                </div>
              </div>
            </li>

            <li class="dropdown">
              <a class="dropdown-toggle" href="#" data-toggle="dropdown">Resource Library</a>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="case-studies">Case studies</a>
                <a class="dropdown-item" href="blogs">Blogs</a>
                <!--<a class="dropdown-item" href="Whitepapers.php">Whitepapers</a>-->
              </div>
            </li>

            <li class="dropdown">
              <a class="dropdown-toggle" href="#" data-toggle="dropdown">IFM 2.0</a>
              <div class="dropdown-menu">
                 <a class="dropdown-item" href="esg-sustainability-commitment">ESG</a>
                <a class="dropdown-item" href="digitisation-solutions">DIGITISATION </a>
                <a class="dropdown-item" href="automation-solutions">Automation</a>
                <!--<a class="dropdown-item" href="#">TECHNOLOGY</a>
                <a class="dropdown-item" href="contract_model">Contract Models</a>-->
                <a class="dropdown-item" href="cost_optimization">Cost Optimisation </a>
                <a class="dropdown-item" href="compliance">Compliance </a>
             </div>
            </li>

            <!--<li class="dropdown">
              <a class="dropdown-toggle" href="#" data-toggle="dropdown">Value Adds</a>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="#">Contract Models</a>
                <a class="dropdown-item" href="#">Cost saving/ Optimization</a>
                <a class="dropdown-item" href="compliance">Compliance </a>
              </div>
            </li>-->

            <li class="dropdown">
              <a class="dropdown-toggle" href="#" data-toggle="dropdown">Media</a>
              <div class="dropdown-menu">
                <!--<a class="dropdown-item" href="DTSS-in-news">DTSS in News</a>-->
                <a class="dropdown-item" href="gallery">Gallery</a>
                <a class="dropdown-item" href="sampark-gallery">Sampark</a>
              </div>
            </li>

            <li class="dropdown">
              <a class="dropdown-toggle" href="#" data-toggle="dropdown">Career</a>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="current-vacancies">Current Vacancies</a>
                <a class="dropdown-item" href="resume-upload">Resume Upload</a>
              </div>
           </li>

            <li class="dropdown">
              <a class="dropdown-toggle" href="contact-us.php" data-toggle="dropdown">Contact</a>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="contact-us.php">Contact Us</a>
                <a class="dropdown-item" href="branch-locator">Branch Office Locator</a>
              </div>
            </li>
          </ul>
        </div>
      </div>

      <a class="greatPlace" href="#" aria-label="great-place-to-work" >
       <img  src="img/great-place-to-work.png" alt="" class="img-fluid" />
      </a>
    </nav>

  </header>
  <style type="text/css">
    @media (min-width: 992px) {
      .default-header {
        z-index: 1000001 !important;
      }
      .navbar-nav > .dropdown {
        position: relative;
      }
      .navbar-nav > .dropdown > .dropdown-toggle {
        position: relative;
        display: inline-block;
        width: auto;
        padding-right: 22px !important;
        white-space: nowrap;
      }
      .navbar-nav > .dropdown > .dropdown-toggle::after {
        position: absolute;
        top: 50%;
        right: 10px;
        display: block;
        width: 10px;
        height: 10px;
        border: 0;
        line-height: 10px;
        margin: 0;
        transform: translateY(-50%);
      }
      .navbar-nav > .dropdown > .dropdown-menu {
        display: none !important;
        position: absolute;
        top: 100%;
        left: 0;
        margin: 0;
        min-width: 220px;
        padding: 8px 0;
        border: 1px solid #e5e5e5;
        border-radius: 0;
        background: #fff;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        opacity: 1;
        visibility: visible;
        z-index: 1000002;
      }
      .navbar-nav > .dropdown:last-child > .dropdown-menu {
        right: 0;
        left: auto;
      }
      .navbar-nav > .dropdown:hover > .dropdown-menu,
      .navbar-nav > .dropdown:focus-within > .dropdown-menu,
      .navbar-nav > .dropdown > .dropdown-menu.show {
        display: block !important;
      }
    }
    .parsley-required{
      color: red;
    }
    .parsley-custom-error-message{
      color: red;
    }
    .parsley-minlength{
      color: red;
    }
    .parsley-maxlength{
      color: red;
    }
  </style>
  
  <!-- ================ End Header Area ================= -->
<a class="book-free-facility" href="#" data-toggle="modal" data-target="#exampleModal" aria-label="Book a free facility">
 <img src="img/book-free-facility-audit.png" alt="" class="img-fluid" /> </a> 

  <!-- Book A Free Facility Audit -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">BOOK A FREE FACILITY AUDIT</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="form" action="store_facility_audit.php" method="post" role="form" data-parsley-validate="parsley" enctype="multipart/form-data">
      <input type="hidden" name="form_source" value="popup">
          <!-- honeypot: hidden from humans, filled in by bots -->
          <div style="position:absolute;left:-9999px;top:-9999px;" aria-hidden="true">
            <input type="text" name="website_url" tabindex="-1" autocomplete="off">
          </div>

      <div class="modal-body">
          <?php if ($auditPopupError): ?>
            <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($auditPopupError['message'], ENT_QUOTES, 'UTF-8'); ?></div>
          <?php endif; ?>
          <div class="form-group">
            <label for="auditPopupName">Name</label>
            <input type="text" id="auditPopupName" class="form-control" name="name" placeholder="Name" required="" value="<?php echo htmlspecialchars(isset($auditPopupValues['name']) ? $auditPopupValues['name'] : '', ENT_QUOTES, 'UTF-8'); ?>">
          </div>
           <div class="form-group">
            <label for="auditPopupEmail">Work Email</label>
            <input type="email" id="auditPopupEmail" class="form-control" name="email" placeholder="Work Email" data-parsley-error-message="Please enter valid email." required="" value="<?php echo htmlspecialchars(isset($auditPopupValues['email']) ? $auditPopupValues['email'] : '', ENT_QUOTES, 'UTF-8'); ?>">
          </div>
          <div class="form-group">
            <label for="auditPopupPhone">Contact Number</label>
            <input type="tel" id="auditPopupPhone" class="form-control" name="mobile_no" placeholder="Contact Number" pattern="[0-9+ ()-]{10,15}" data-parsley-pattern="^[+]?[0-9 -]{10,15}$" data-parsley-pattern-message="Please enter a valid 10 to 15 digit contact number" required="" value="<?php echo htmlspecialchars(isset($auditPopupValues['mobile_no']) ? $auditPopupValues['mobile_no'] : (isset($auditPopupValues['phone']) ? $auditPopupValues['phone'] : ''), ENT_QUOTES, 'UTF-8'); ?>">
          </div>
          <div class="form-group">
            <label for="auditPopupOrganisation">Organisation Name</label>
            <input type="text" id="auditPopupOrganisation" class="form-control" name="organisation_name" placeholder="Organisation Name" required="" value="<?php echo htmlspecialchars(isset($auditPopupValues['organisation_name']) ? $auditPopupValues['organisation_name'] : (isset($auditPopupValues['organization_name']) ? $auditPopupValues['organization_name'] : ''), ENT_QUOTES, 'UTF-8'); ?>">
          </div>
          <div class="form-group">
            <label style="font-size:12px;line-height:18px;text-transform:none;margin-bottom:6px;"><input type="checkbox" name="privacy_consent" value="yes" required> I accept the <a href="privacy-policy.php" target="_blank" rel="noopener">Privacy Policy</a>.
            </label>
<p class="form-note" style="font-size:11px;line-height:16px;color:#555;text-align:left;margin:0 0 8px;">DTSS uses your details to respond to this request and keeps them up to 24 months.</p>
          </div>

               </div>
                <div class="modal-footer">
        <button type="button" onclick="function_form_submit();" class="btn btn-primary">Submit</button>
      </div>
        </form>
          
      </div>
     
    </div>
  </div>
</div>