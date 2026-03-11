<!doctype html>
<html lang="en">


<?php require 'head.php'; ?>

<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>
        <?php require 'sidebar.php'; ?>



        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="text-center text-success">आंगनवाड़ी कार्यकर्ती /सहायिका ऑनलाइन व्यक्तिगत
                                        पत्रावली <br><br></h4><br>

                                    <div class="row">
                                        <div class="col-md-2"></div>
                                        <div class="col-md-8">
                                            <?php include 'table_top.php'; ?>
                                            <h4 class="card-title text-center">Step 3 : <span>अपलोड प्रमाण पत्र
                                            </h4><br>
                                            <div class="table-responsive table-compressed">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>शैक्षिक अर्हता </th>
                                                            <th>अपलोड प्रमाण पत्र</th>
                                                            <th>-</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>हाई स्कूल
                                                                <br><span style="color:#0c5012;">अपलोड 10वी कक्षा की
                                                                    अंकतालिका
                                                                    अथवा अन्य समकक्ष प्रमाण पत्र</span>
                                                            </td>
                                                            <td>
                                                                <input type="file" name="tenth" id="file"
                                                                    onchange="Filevalidation()" accept="image/*"
                                                                    placeholder="Upload 8th class certificate"
                                                                    required="">
                                                            </td>
                                                            <td><small>upto 100kb</small></td>

                                                        </tr>
                                                        <tr>
                                                            <td>इण्टर मीडियट
                                                                <br> <span style="color:#0c5012;">अपलोड 12वी कक्षा की
                                                                    अंकतालिका
                                                                    अथवा अन्य समकक्ष प्रमाण पत्र</span>
                                                            </td>
                                                            <td>
                                                                <input type="file" name="twelvth" id="file1"
                                                                    accept="image/*" onchange="Filevalidation1()"
                                                                    placeholder="Upload 12th class certificate"
                                                                    required="">

                                                            </td>
                                                            <td><small>upto 100kb</small></td>
                                                        </tr>
                                                        <tr>
                                                            <td>स्नातक <br><span style="color:#0c5012;">अपलोड स्नातक
                                                                    प्रमाण
                                                                    पत्र/अंकतालिका</span></td>
                                                            </td>
                                                            <td>
                                                                <input type="file" name="grad" accept="image/*"
                                                                    id="file2" onchange="Filevalidation2()"
                                                                    placeholder="Upload graduation certificate"
                                                                    required="">

                                                            </td>
                                                            <td><small>upto 100kb</small></td>
                                                        </tr>

                                                        <tr>
                                                            <td>स्नातकोत्तर <br><span style="color:#0c5012;">अपलोड
                                                                    स्नातकोत्तर
                                                                    प्रमाण पत्र/अंकतालिका</span></td>
                                                            </td>
                                                            <td>
                                                                <input type="file" name="pg" accept="image/*" id="file3"
                                                                    onchange="Filevalidation3()"
                                                                    placeholder="Upload graduation certificate"
                                                                    required="">

                                                            </td>
                                                            <td><small>upto 100kb</small></td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="form-group">
                                                <label>अन्य प्रमाण पत्रों का विवरण :<span
                                                        style="color:#d00000; font-weight:800; ">*</span></label>
                                                <div class="table-responsive table-compressed">
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>

                                                                <th>अन्य प्रमाण </th>
                                                                <th>अपलोड प्रमाण पत्र</th>
                                                                <th>-</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            <tr>
                                                                <td>

                                                                    आर्थिक रूप से कमजोर वर्ग विषयक प्रमाण पत्र <br>
                                                                    <br>

                                                                    </span>
                                                                </td>
                                                                <td>
                                                                    <input type="file" name="caste_cert"
                                                                        accept="image/*" id="file4"
                                                                        onchange="Filevalidation4()"
                                                                        placeholder="Caste Certificate" required="">

                                                                </td>
                                                                <td><small>upto 100kb</small></td>
                                                            </tr>
                                                            <tr>
                                                                <td>

                                                                    आरक्षित श्रेणी/जाति प्रमाण पत्र<br>

                                                                    </span>
                                                                </td>
                                                                <td>
                                                                    <input type="file" name="caste_cert"
                                                                        accept="image/*" id="file4"
                                                                        onchange="Filevalidation4()"
                                                                        placeholder="Caste Certificate" required="">

                                                                </td>
                                                                <td><small>upto 100kb</small></td>
                                                            </tr>

                                                            <tr>
                                                                <td>सक्षम अधिकारी द्वारा जारी स्थाई निवास/मूल निवास
                                                                    प्रमाण पत्र की
                                                                    छाया प्रति संलग्न करें।</span></td>
                                                                <td>
                                                                    <input type="file" name="domicile" accept="image/*"
                                                                        id="file5" onchange="Filevalidation5()"
                                                                        required="" />

                                                                </td>
                                                                <td><small>upto 100kb</small></td>
                                                            </tr>

                                                            <tr>
                                                                <td>आंगनबाड़ी कार्यकर्त्री/मिनी कार्यकर्त्री के पद पर
                                                                    कार्य करने
                                                                    विषयक अनुभव प्रमाण पत्र </td>
                                                                <td>

                                                                    <input type="file" name="exp_crt" accept="image/*"
                                                                        id="file6" onchange="Filevalidation6()"
                                                                        required="">

                                                                </td>
                                                                <td><small>upto 100kb</small></td>
                                                            </tr>

                                                            <tr>
                                                                <td>दिव्यांग श्रेणी प्रमाण पत्र </td>
                                                                <td>

                                                                    <input type="file" name="divyang_up"
                                                                        accept="image/*" id="file7"
                                                                        onchange="Filevalidation7()" required="">

                                                                </td>
                                                                <td><small>upto 100kb</small></td>
                                                            </tr>

                                                            <tr>
                                                                <td>स्वतंत्रता संग्राम सैनानी के आश्रित प्रमाण पत्र
                                                                </td>
                                                                <td>

                                                                    <input type="file" name="swatantra_up" id="file8"
                                                                        onchange="Filevalidation8()" accept="image/*"
                                                                        required="">

                                                                </td>
                                                                <td><small>upto 100kb</small></td>
                                                            </tr>

                                                            <tr>
                                                                <td>आंगनवाड़ी राष्ट्रीय पुरस्कार प्रमाण पत्र </td>
                                                                <td>

                                                                    <input type="file" name="arp_up" accept="image/*"
                                                                        id="file9" onchange="Filevalidation9()"
                                                                        required="">

                                                                </td>
                                                                <td><small>upto 100kb</small></td>
                                                            </tr>

                                                            <tr>
                                                                <td>आंगनवाड़ी कार्यकर्त्री राज्य स्तरीय पुरस्कार प्रमाण
                                                                    पत्र </td>
                                                                <td>

                                                                    <input type="file" name="akrp_up" accept="image/*"
                                                                        id="file10" onchange="Filevalidation10()"
                                                                        required="">

                                                                </td>
                                                                <td><small>upto 100kb</small></td>
                                                            </tr>

                                                            <tr>
                                                                <td>फोटो </td>
                                                                <td>
                                                                    <input type="file" accept="image/*" name="photo_img"
                                                                        id="file11" onchange="Filevalidation11()"
                                                                        required="">

                                                                </td>
                                                                <td><small>upto 100kb</small></td>
                                                            </tr>

                                                            <tr>
                                                                <td>हस्ताक्षर</td>
                                                                <td>
                                                                    <input type="file" accept="image/*" name="signature"
                                                                        id="file12" onchange="Filevalidation12()"
                                                                        required="">

                                                                </td>
                                                                <td><small>upto 100kb</small></td>
                                                            </tr>



                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class=" form-group">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label style="color: red;">1. प्रार्थी द्वारा ऑनलाइन फॉर्मेट मे दी
                                                            गई सभी
                                                            सूचना सही होनी चाहिए गलत जानकारी देने पर विभाग
                                                            द्वारा कार्यवाही की जा सकती है।
                                                            <input type="checkbox" required="" />
                                                        </label>


                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <label style="color: red;">2. ऑनलाइन फॉर्मेट मे भरी गई सूचनाओं को
                                                        प्रमाणित
                                                        करने के लिए प्रार्थी के पास सम्बंधित दस्तावेज
                                                        होने आवश्यक है 
                                                        <!-- चयन के समय सत्यापित प्रतिलिपि के
                                                        साथ मुल प्रामाण पत्रो का होना आवश्यक
                                                        होगा। -->
                                                        <input type="checkbox" required="" />
                                                    </label>

                                                </div>
                                            </div>

                                            <!-- <div class="col-md-12">
                                                <label style="color: red;">3. आवेदन की प्रक्रिया केवल ऑंनलाईन ही है अन्य
                                                    किसी भी माध्यम से आवेदन फॉर्म को स्वीकार नही
                                                    किया जायेगा।
                                                    <input type="checkbox" required="" />
                                                </label>

                                            </div> -->

                                            <!-- <div class="col-md-12">
                                                <label style="color: red;">4. प्रार्थी द्वारा केवल एक ही आवेदन स्वीकार
                                                    किया जायेगा एक से अधिक आवेदन करने पर आवेदन पत्र
                                                    निरस्थ कर दिया जायेगा।
                                                    <input type="checkbox" required="" />
                                                </label>

                                            </div> -->

                                            <div class="col-md-12">
                                                <label style="color: red;">3. ऑनलाइन फॉर्मेट में दी गई जानकारी मे कोई भी
                                                    त्रुटि पाये जाने पर नियम आनुसार कार्यवाही विभाग
                                                    द्वारा की जायेगी।
                                                    <input type="checkbox" required="" />
                                                </label>

                                            </div>

                                        </div>

                                    </div>
                                </div>
                                <div class=" col-md-2">
                                </div>

                            </div>



                        </div>
                    </div>
                </div> <!-- end col -->

            </div>

            <!-- profile contant section -->

            <!-- end user profile section -->
        </div>
    </div>
    </div>
    </div>
    <?php
    if (isset($_POST['update'])) {

        $sector_incharge = $_POST['sector_incharge'];
        $password = $_POST['password'];
        $incharge_mob = $_POST['incharge_mob'];

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        $sqler = "update sector_login set sector_incharge='$sector_incharge', password='$password',incharge_mob='$incharge_mob', updated_on='$date' where id='$edi_id'";

        $result = mysqli_query($con, $sqler) or die("Error:database not connected");
        if ($result) {
            echo "<script>alert('Mahalakshmi Kit Data Updated Successfully...')</script>";
            echo "<script>window.open('mahalakshmi_stock.php','_self')</script>";
        } else {
            echo "<script>alert('Something went Wrong...')</script>";
            echo "<script>window.open('mahalakshmi_stock.php','_self')</script>";
        }
    }
    ?>

    <?php include 'bottom_links.php'; ?>
</body>

</html>