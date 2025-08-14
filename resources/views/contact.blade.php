@extends('layout.default')
@section('title','contact')
@section('main-content')



 <div class="container-fluid" style="background-color: #30006b;">
  <div class="container contact-section">
    <div class="row align-items-start">
      <!-- Left Section -->
      <div class="col-md-5 mb-5 mb-md-0">
        <div class="contact-header mb-4">
          <h1>Let's have<br />a talk now!</h1>
        </div>
        <div class="contact-infos">
          <p><strong>Address</strong><br />Anekal Road, Chandapura, Taluk Bengaluru, Karnataka – 560081</p>
          <p><strong>Phone</strong><br />+91 7598367696</p>
          <p><strong>Email</strong><br />info@webads.live</p>
        </div>
        <div class="social-icons mt-4">
          <a href="https://www.facebook.com/profile.php?id=61577605426161" target="_blank"><i class="fab fa-facebook-f"></i></a>
          <a href="#" target="_blank"><i class="fab fa-twitter" ></i></a>
          <a href="https://www.linkedin.com/in/sabarinath-veeramuthu?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank"><i class="fab fa-linkedin-in"></i></a>
          <a href="https://www.instagram.com/web.ads?igsh=MWR5MDVjOHY3OTY4YQ==" ><i class="fab fa-instagram"></i></a>
        </div>
      </div>

      <!-- Right Section (Form) -->
      <div class="col-md-7">
        @if(session('success'))
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '{{ session('success') }}',
        confirmButtonColor: '#630cb0',
        timer: 3000,
        timerProgressBar: true
      });
    });
  </script>
@endif

        <form class="contact-form row g-4" action="{{url('/post-mail')}}" method="POST">
            @csrf
          <div class="col-md-6">
            <label class="form-label">First Name*</label>
            <input type="text" class="form-control" name="f_name" placeholder="Enter first name" required/>
          </div>
          <div class="col-md-6">
            <label class="form-label">Last Name</label>
            <input type="text" class="form-control" name="l_name" placeholder="Enter last name" required/>
          </div>
          <div class="col-md-6">
            <label class="form-label">Company Name*</label>
            <input type="text" class="form-control" name="company_name" placeholder="Enter company name" required />
          </div>
          <div class="col-md-6">
            <label class="form-label">Email*</label>
            <input type="email" class="form-control" name="email" placeholder="Enter email address" required />
          </div>
          <div class="col-md-6">
            <label class="form-label">Mobile Phone Number*</label>
            <input type="text" class="form-control" name="mobile" placeholder="Enter phone number" required />
          </div>
          <div class="col-md-6">
            <label class="form-label">Please Select Country*</label>
            <select class="form-select" name="country" required>
              <option  selected disabled>Select country</option>
              <option class="blo" value="AF">Afghanistan</option>
              <option class="blo" value="AL">Albania</option>
              <option class="blo" value="DZ">Algeria</option>
              <option class="blo" value="AS">American Samoa</option>
              <option class="blo" value="AD">Andorra</option>
              <option class="blo" value="AO">Angola</option>
              <option class="blo" value="AI">Anguilla</option>
              <option class="blo" value="AQ">Antarctica</option>
              <option class="blo" value="AG">Antigua and Barbuda</option>
              <option class="blo" value="AR">Argentina</option>
              <option class="blo" value="AM">Armenia</option>
              <option class="blo" value="AW">Aruba</option>
              <option class="blo" value="AU">Australia</option>
              <option class="blo" value="AT">Austria</option>
              <option class="blo" value="AZ">Azerbaijan</option>
              <option class="blo" value="BS">Bahamas</option>
              <option class="blo" value="BH">Bahrain</option>
              <option class="blo" value="BD">Bangladesh</option>
              <option class="blo" value="BB">Barbados</option>
              <option class="blo" value="BY">Belarus</option>
              <option class="blo" value="BE">Belgium</option>
              <option class="blo" value="BZ">Belize</option>
              <option class="blo" value="BJ">Benin</option>
              <option class="blo" value="BM">Bermuda</option>
              <option class="blo" value="BT">Bhutan</option>
              <option class="blo" value="BO">Bolivia</option>
              <option class="blo" value="BA">Bosnia and Herzegovina</option>
              <option class="blo" value="BW">Botswana</option>
              <option class="blo" value="BV">Bouvet Island</option>
              <option class="blo" value="BR">Brazil</option>
              <option class="blo" value="IO">British Indian Ocean Territory</option>
              <option class="blo" value="BN">Brunei Darussalam</option>
              <option class="blo" value="BG">Bulgaria</option>
              <option class="blo" value="BF">Burkina Faso</option>
              <option class="blo" value="BI">Burundi</option>
              <option class="blo" value="KH">Cambodia</option>
              <option class="blo" value="CM">Cameroon</option>
              <option class="blo" value="CA">Canada</option>
              <option class="blo" value="CV">Cape Verde</option>
              <option class="blo" value="KY">Cayman Islands</option>
              <option class="blo" value="CF">Central African Republic</option>
              <option class="blo" value="TD">Chad</option>
              <option class="blo" value="CL">Chile</option>
              <option class="blo" value="CN">China</option>
              <option class="blo" value="CX">Christmas Island</option>
              <option class="blo" value="CC">Cocos (Keeling) Islands</option>
              <option class="blo" value="CO">Colombia</option>
              <option class="blo" value="KM">Comoros</option>
              <option class="blo" value="CG">Congo</option>
              <option class="blo" value="CD">Congo, Democratic Republic of the</option>
              <option class="blo" value="CK">Cook Islands</option>
              <option class="blo" value="CR">Costa Rica</option>
              <option class="blo" value="CI">Côte d’Ivoire</option>
              <option class="blo" value="HR">Croatia</option>
              <option class="blo" value="CU">Cuba</option>
              <option class="blo" value="CY">Cyprus</option>
              <option class="blo" value="CZ">Czech Republic</option>
              <option class="blo" value="DK">Denmark</option>
              <option class="blo" value="DJ">Djibouti</option>
              <option class="blo" value="DM">Dominica</option>
              <option class="blo" value="DO">Dominican Republic</option>
              <option class="blo" value="EC">Ecuador</option>
              <option class="blo" value="EG">Egypt</option>
              <option class="blo" value="SV">El Salvador</option>
              <option class="blo" value="GQ">Equatorial Guinea</option>
              <option class="blo" value="ER">Eritrea</option>
              <option class="blo" value="EE">Estonia</option>
              <option class="blo" value="ET">Ethiopia</option>
              <option class="blo" value="FK">Falkland Islands (Malvinas)</option>
              <option class="blo" value="FO">Faroe Islands</option>
              <option class="blo" value="FJ">Fiji</option>
              <option class="blo" value="FI">Finland</option>
              <option class="blo" value="FR">France</option>
              <option class="blo" value="GF">French Guiana</option>
              <option class="blo" value="PF">French Polynesia</option>
              <option class="blo" value="TF">French Southern Territories</option>
              <option class="blo" value="GA">Gabon</option>
              <option class="blo" value="GM">Gambia</option>
              <option class="blo" value="GE">Georgia</option>
              <option class="blo" value="DE">Germany</option>
              <option class="blo" value="GH">Ghana</option>
              <option class="blo" value="GI">Gibraltar</option>
              <option class="blo" value="GR">Greece</option>
              <option class="blo" value="GL">Greenland</option>
              <option class="blo" value="GD">Grenada</option>
              <option class="blo" value="GP">Guadeloupe</option>
              <option class="blo" value="GU">Guam</option>
              <option class="blo" value="GT">Guatemala</option>
              <option class="blo" value="GG">Guernsey</option>
              <option class="blo" value="GN">Guinea</option>
              <option class="blo" value="GW">Guinea-Bissau</option>
              <option class="blo" value="GY">Guyana</option>
              <option class="blo" value="HT">Haiti</option>
              <option class="blo" value="HM">Heard Island and McDonald Islands</option>
              <option class="blo" value="VA">Holy See (Vatican City State)</option>
              <option class="blo" value="HN">Honduras</option>
              <option class="blo" value="HK">Hong Kong</option>
              <option class="blo" value="HU">Hungary</option>
              <option class="blo" value="IS">Iceland</option>
              <option class="blo" value="IN">India</option>
              <option class="blo" value="ID">Indonesia</option>
              <option class="blo" value="IR">Iran, Islamic Republic of</option>
              <option class="blo" value="IQ">Iraq</option>
              <option class="blo" value="IE">Ireland</option>
              <option class="blo" value="IM">Isle of Man</option>
              <option class="blo" value="IL">Israel</option>
              <option class="blo" value="IT">Italy</option>
              <option class="blo" value="JM">Jamaica</option>
              <option class="blo" value="JP">Japan</option>
              <option class="blo" value="JE">Jersey</option>
              <option class="blo" value="JO">Jordan</option>
              <option class="blo" value="KZ">Kazakhstan</option>
              <option class="blo" value="KE">Kenya</option>
              <option class="blo" value="KI">Kiribati</option>
              <option class="blo" value="KP">Korea, Democratic People’s Republic of</option>
              <option class="blo" value="KR">Korea, Republic of</option>
              <option class="blo" value="KW">Kuwait</option>
              <option class="blo" value="KG">Kyrgyzstan</option>
              <option class="blo" value="LA">Lao People’s Democratic Republic</option>
              <option class="blo" value="LV">Latvia</option>
              <option class="blo" value="LB">Lebanon</option>
              <option class="blo" value="LS">Lesotho</option>
              <option class="blo" value="LR">Liberia</option>
              <option class="blo" value="LY">Libya</option>
              <option class="blo" value="LI">Liechtenstein</option>
              <option class="blo" value="LT">Lithuania</option>
              <option class="blo" value="LU">Luxembourg</option>
              <option class="blo" value="MO">Macao</option>
              <option class="blo" value="MK">North Macedonia</option>
              <option class="blo" value="MG">Madagascar</option>
              <option class="blo" value="MW">Malawi</option>
              <option class="blo" value="MY">Malaysia</option>
              <option class="blo" value="MV">Maldives</option>
              <option class="blo" value="ML">Mali</option>
              <option class="blo" value="MT">Malta</option>
              <option class="blo" value="MH">Marshall Islands</option>
              <option class="blo" value="MQ">Martinique</option>
              <option class="blo" value="MR">Mauritania</option>
              <option class="blo" value="MU">Mauritius</option>
              <option class="blo" value="YT">Mayotte</option>
              <option class="blo" value="MX">Mexico</option>
              <option class="blo" value="FM">Micronesia, Federated States of</option>
              <option class="blo" value="MD">Moldova, Republic of</option>
              <option class="blo" value="MC">Monaco</option>
              <option class="blo" value="MN">Mongolia</option>
              <option class="blo" value="AE">United Arab Emirates</option>
              <option class="blo" value="GB">United Kingdom of Great Britain and Northern Ireland</option>
              <option class="blo" value="US">United States of America</option>
              <option class="blo" value="ZW">Zimbabwe</option>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label">Existing Website URL (if any)</label>
            <input type="text" name="weburl" class="form-control" placeholder="https://yourwebsite.com" />
          </div>
          <div class="col-12">
            <label class="form-label">Project Details</label>
            <textarea class="form-control" name="project_detail" rows="4" placeholder="Tell us about your project..." required></textarea>
          </div>
          <div class="col-12 text-center">
            <button type="submit"  class="btn btn-light w-25 mt-3">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  </div>
  


  <section class="py-5">
  <div class="container">
    <h2 class="section-title">Where to Find Us</h2>
    <div class="row g-4 find-us-row">

      <!-- Chennai -->
      <div class="col-lg-3 col-md-6 office-col">
        <div class="office-card text-center">
          <img src="images/chennai.jpg" alt="Chennai Office">
          <h5>Chennai</h5>
          <p>Asvini Amarisa, 77, </p>
          <p>Kalasathamman Koil St, </p>
          <p>Kanu Nagar, Ramapuram, Chennai, </p>
          <p>Tamil Nadu 600089</p>
          <div class="card-footerss">
            <a href="https://wa.me/917598367696" class="btn-map">Contact</a>
            <div class="contact-info mt-2">
              <span>pdwebads@gmail.com</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Bangalore -->
      <div class="col-lg-3 col-md-6 office-col">
        <div class="office-card text-center">
          <img src="images/banglore.jpg" alt="Bangalore Office">
          <h5>Bangalore</h5>
          <p>Sy. No. 39/1 & 39/2, Opposite </p>
          <p>to Green Apple Villas, Iggaluru,</p>
          <p>Anekal Road, Chandapura, Taluk Bangalore,</p>
          <p>Bengaluru, Karnataka – 560081</p>
          <div class="card-footerss">
            <a href="https://wa.me/917598367696" class="btn-map">Contact</a>
            <div class="contact-info mt-2">
              <span>pdwebads@gmail.com</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Hosur -->
      <div class="col-lg-3 col-md-6 office-col">
        <div class="office-card text-center">
          <img src="images/hosur.jpg" alt="Hosur Office">
          <h5>Hosur</h5>
          <p>Gokul Nagar, Hosur, </p>
          <p>Naligabetta Agraharam,</p>
          <p>Tamil Nadu 635109</p>
          <div class="card-footerss">
            <a href="https://wa.me/917598367696" class="btn-map">Contact</a>
            <div class="contact-info mt-2">
              <span>pdwebads@gmail.com</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Dubai -->
      <div class="col-lg-3 col-md-6 office-col">
        <div class="office-card text-center">
          <img src="images/dubai.jpg" alt="Dubai Office">
          <h5>Dubai</h5>
          <p>Al Qusais, </p>
          <p>Dubai, UAE</p>
          <div class="card-footerss">
            <a href="https://wa.me/917598367696" class="btn-map">Contact</a>
            <div class="contact-info mt-2">
              <span>pdwebads@gmail.com</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<div class="container-fluid">
  <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3892.0992807392226!2d77.83122347507194!3d12.706942687584627!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMTLCsDQyJzI1LjAiTiA3N8KwNTAnMDEuNyJF!5e0!3m2!1sen!2sin!4v1752595189672!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>

















@endsection
