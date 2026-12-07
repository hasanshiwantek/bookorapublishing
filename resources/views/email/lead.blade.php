<!DOCTYPE html>
<html lang="en">

<head>
    <link href="{{ URL::asset('css/bootstrap.min.css'); }}" rel="stylesheet">
    <title>PDF</title>
    <style>
        section.Form-Fields {
            padding: 50px 0 100px 0;
        }

        section.Form-Fields h1.text-center {
            font-size: 44px;
        }

        section.Form-Fields form {
            padding: 35px 50px;
        }

        section.Form-Fields form .fields label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }

        section.Form-Fields form .fields label.mb-0 {
            display: inline;
        }

        section.Form-Fields form .fields input {
            font-size: 16px;
            height: 50px;
            padding: 0 31px;
            color: rgb(0 0 0 / 70%);
            font-weight: 500;
            font-size: 16px;
            box-shadow: none !important;
            border: none;
            outline: none;
            background: #e9e9e9;
            margin-bottom: 35px;
            border-radius: 0;
            display: block;
            width: 100%;
        }

        section.Form-Fields form .fields {
            /* padding: 12px 0; */
        }

        section.Form-Fields form .logobrief h3 {
            color: #282863;
            font-size: x-large;
            font-weight: 600;
            padding: 0 0 30px 0;
        }

        section.Form-Fields h2.text-center {
            font-size: 20px;
            padding: 20px;
        }

        section.Form-Fields form .fields input[type="checkbox"] {
            height: auto;
            width: auto;
            margin-bottom: 0;
            display: inline;
            position: relative;
            top: -2px;
        }

        section.Form-Fields form .fields img {
            max-width: 70%;
            margin: 15px 0;
        }

        section.Form-Fields form .fields input[type="submit"] {
            background: #282863;
            border: 2px solid transparent;
            transition: 0.3s;
            color: #fff;
        }

        section.Form-Fields form .fields input[type="submit"]:hover {
            background: transparent;
            color: #282863;
            border: 2px solid #282863;
        }

        section.submission-section {
            padding: 150px 0 100px 0;
        }

        section.Form-Fields form .fields input[type="file"] {
            padding: 13px 31px;
        }

        section.Form-Fields.brief form .fields label {
            font-size: 20px;
        }

        section.Form-Fields.brief form .fields label.data {
            background: #e2e2e2;
            height: auto;
            padding: 15px 10px;
            font-size: 17px;
            color: #000;
            /* overflow-x: scroll; */
        }
    </style>
</head>

<body>


    <!-- ===========Form============== -->
    <section id="website-brief-form" class="Form-Fields brief">
        <div class="container">
            <!-- <div class="logoimg text-center p-4 d-flex justify-content-center">
      <img src="assets/img/main-logo.png" />
    </div> -->
            <h1 class="text-center">Lead Details</h1>
            <p class="text-center text-black">
                (Thank you for choosing Bookora Publishing. Kindly Fill in the form and
                submit it in order to begin your Project).
            </p>

            <form action="" method="POST" enctype="multipart/form-data">
                <!-- Panel 1 -->

                <div class="form_panel">
                    <div class="row mx-auto">

                        <div class="col-md-12">
                            <h1>Contact</h1>
                            <div class="fields">
                                <label for="YourName">1) Name : </label>
                                <label class="data">@if($_REQUEST['firstName'] != null){{$_REQUEST['firstName']}}@endif</label>

                            </div>
                            <div class="fields">
                                <label for="YourCtc">2) Email Address : </label>
                                <label class="data">@if($_REQUEST['emailAddress'] != null){{$_REQUEST['emailAddress']}}@endif</label>

                            </div>

                        </div>

                    </div>
                    <div class="row mx-auto">
                        <div class="col-md-12">

                            <div class="fields">
                                <label for="Address">3) Contact # : </label>
                                <label class="data">@if($_REQUEST['mobileNumber'] != null){{$_REQUEST['mobileNumber']}}@endif</label>

                            </div>

                        </div>

                        <div class="col-md-12">

                            <div class="fields">
                                <label for="Email">4) Message : </label>
                                <label class="data">@if($_REQUEST['description'] != null){{$_REQUEST['description']}}@endif</label>

                            </div>

                        </div>

                    </div>

                  
                </div>

                <!-- Panel 2 -->

                <!-- =====Submit Button===== -->
            </form>
        </div>
    </section>

</body>

</html>