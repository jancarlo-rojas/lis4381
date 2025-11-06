<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="My online portfolio that illustrates skills acquired while working through various project requirements.">
    <meta name="author" content="Your Name Here!">
    <link rel="icon" href="favicon.ico">

    <title>LIS4381 - Assignment4</title>
    <?php include_once("../css/include_css.php"); ?>
        <style>
            /* Bubble-style inputs */
            .form-vertical .form-group label { display:block; margin-bottom:6px; font-weight:600; color:#333; text-align:center; }
            /* center the bubble inputs under their labels */
            .bubble-row { display:flex; justify-content:center; gap:8px; flex-wrap:wrap; align-items:center; width:100%; margin-top:6px; }
            .bubble-input {
                display:inline-block;
                width:auto !important;
                min-width:110px;
                padding:6px 12px;
                border-radius:999px;
                border:1px solid #d0d7de;
                background:#ffffff;
                box-shadow: 0 1px 2px rgba(16,24,40,0.04);
                font-size:14px;
            }
            .bubble-input { flex: 0 0 auto; }
            .bubble-input:focus { outline:none; box-shadow:0 6px 18px rgba(3,102,214,0.06); border-color:#2b7be3; }
            .bubble-textarea {
                display:block;
                width:100%;
                padding:10px 14px;
                border-radius:8px;
                min-height:120px;
                resize:vertical;
                border:1px solid #d0d7de;
                background:#fff;
            }
            /* center the button */
            .form-vertical .form-group.text-center { margin-top:14px; }

            /* Card container to match screenshot-like layout */
            .form-card { max-width:760px; margin:18px auto; padding:22px; background: linear-gradient(#ffffff,#fbfdff); border-radius:12px; box-shadow:0 6px 20px rgba(16,24,40,0.08); border:1px solid rgba(16,24,40,0.04); }
            /* ensure form content is centered at top */
            .form-card .form-vertical { display:block; }
            .form-card h2 { margin-top:0; }
        </style>
</head>
<body>

    <?php include_once("../global/nav.php"); ?>

    <div class="container">
        <div class="starter-template">
            <div class="page-header">
                <?php include_once("global/header.php"); ?>    
            </div>

            <h2>Pet Stores</h2>
            <p>Basic Client Side Validation relying on Bootstrap</p>

            <div class="form-card">
            <form id="defaultForm" method="post" class="form-vertical" action="#">
                                <div class="form-group">
                                        <label for="name">Name</label>
                                        <div class="bubble-row">
                                            <input id="name" type="text" class="form-control bubble-input" name="name" />
                                        </div>
                                </div>

                                <div class="form-group">
                                                            <label for="email">Email</label>
                                                            <div class="bubble-row">
                                                                <input id="email" type="email" class="form-control bubble-input" name="email" pattern="^([a-z0-9_\.-]+)@([\da-z\.-]+)\.([a-z\.]{2,6})$" oninput="this.value = this.value.toLowerCase();" />
                                                            </div>
                                </div>

                                <div class="form-group">
                                        <label for="street">Street</label>
                                        <div class="bubble-row">
                                            <input id="street" type="text" class="form-control bubble-input" name="street" />
                                        </div>
                                </div>

                                <div class="form-group">
                                        <label for="city">City</label>
                                        <div class="bubble-row">
                                            <input id="city" type="text" class="form-control bubble-input" name="city" />
                                        </div>
                                </div>

                                <div class="form-group">
                                        <label for="state">State</label>
                                        <div class="bubble-row">
                                            <input id="state" type="text" class="form-control bubble-input" name="state" maxlength="2" />
                                        </div>
                                </div>

                                <div class="form-group">
                                        <label for="zip">Zip</label>
                                        <div class="bubble-row">
                                            <input id="zip" type="text" class="form-control bubble-input" name="zip" />
                                        </div>
                                </div>

                                <div class="form-group">
                                        <label for="phone">Phone</label>
                                        <div class="bubble-row">
                                            <input id="phone" type="tel" inputmode="numeric" pattern="\d{10}" maxlength="10" minlength="10" class="form-control bubble-input" name="phone" />
                                        </div>
                                        <div id="phone-feedback" class="help-block text-danger" style="display:none; text-align:center; margin-top:6px;"></div>
                                </div>

                <div class="form-group">
                    <label for="store_url">Pet Store URL</label>
                    <div class="bubble-row">
                        <input id="store_url" type="url" class="form-control bubble-input" name="store_url" maxlength="100" />
                    </div>
                </div>

                <div class="form-group">
                    <label for="ytd_sales">YTD Sales</label>
                    <div class="bubble-row">
                        <input id="ytd_sales" type="text" inputmode="decimal" class="form-control bubble-input" name="ytd_sales" maxlength="10" pattern="^\d+(?:\.\d+)?$" />
                    </div>
                    <div id="ytd-feedback" class="help-block text-danger" style="display:none; text-align:center; margin-top:6px;"></div>
                </div>

                <!-- Comments/Notes removed per request -->

                <div class="form-group text-center">
                    <button type="submit" class="btn btn-primary" name="add" value="Add">Add</button>
                </div>
            </form>
            </div>

            <?php include_once "global/footer.php"; ?>
        
        </div> <!-- end starter-template -->
    </div> <!-- end container -->

    <!-- Bootstrap JavaScript
    ================================================== -->
    <!-- Placed at end of document so pages load faster -->
    <?php include_once("../js/include_js.php"); ?>

<script type="text/javascript">
//See Regular Expressions: http://www.qcitr.com/usefullinks.htm#lesson7
$(document).ready(function() {

    $('#defaultForm').formValidation({
        message: 'This value is not valid',
        icon: {
            valid: 'fa fa-check',
            invalid: 'fa fa-times',
            validating: 'fa fa-refresh'
        },
        fields: {
            name: {
                validators: {
                    notEmpty: { message: 'Name required' },
                    stringLength: { min: 1, max: 30, message: 'Name no more than 30 characters' },
                    regexp: { regexp: /^[\w\-\s]+$/, message: 'Name can only contain letters, numbers, hyphens, and underscore' }
                }
            },
            		email: {
                	validators: {
                    	notEmpty: { message: 'Email required' },
                    	regexp: { regexp: /^([a-z0-9_\.-]+)@([\da-z\.-]+)\.([a-z\.]{2,6})$/, message: 'Enter a valid email address (lowercase letters, numbers, underscore, dot, hyphen)' }
                	}
            	},
            street: {
                validators: {
                    notEmpty: { message: 'Street required' },
                    stringLength: { min: 1, max: 30, message: 'Street no more than 30 characters' },
                    regexp: { regexp: /^[a-zA-Z0-9,\-\s\.]+$/, message: 'Street can only contain letters, numbers, commas, hyphens, or periods' }
                }
            },
            city: {
                validators: {
                    notEmpty: { message: 'City required' },
                    stringLength: { max: 30, message: 'City no more than 30 characters' },
                    regexp: { regexp: /^[a-zA-Z\-\s]+$/, message: 'City can only contain letters, spaces, and hyphens' }
                }
            },
            state: {
                validators: {
                    notEmpty: { message: 'State required' },
                    regexp: { regexp: /^[A-Za-z]{2}$/, message: 'Enter 2 letter state code' }
                }
            },
            zip: {
                validators: {
                    notEmpty: { message: 'ZIP required' },
                    regexp: { regexp: /^\d{5}(-\d{4})?$/, message: 'Enter a valid ZIP (12345 or 12345-6789)' }
                }
            },
            		phone: {
                	validators: {
                    	notEmpty: { message: 'Phone required' },
                    	stringLength: { min: 10, max: 10, message: 'Phone must be 10 digits' },
                    	regexp: { regexp: /^\d{10}$/, message: 'Enter a 10-digit phone number (numbers only)' }
                	}
            	},

            		store_url: {
                	validators: {
                    	stringLength: { max: 100, message: 'URL must be 100 characters or less' },
                    	regexp: { regexp: /^(https?:\/\/).+/i, message: 'Enter a full URL starting with http:// or https://' }
                	}
            	},

            		ytd_sales: {
                	validators: {
                    	stringLength: { max: 10, message: 'YTD Sales must be 10 characters or less' },
                    	regexp: { regexp: /^\d+(?:\.\d+)?$/, message: 'YTD Sales must contain only numbers and an optional decimal point' }
                	}
            	},
            		// comments field removed
        }
    });
    
    // Real-time feedback handlers that allow typing but show messages
    var phoneField = $('#phone');
    var phoneFb = $('#phone-feedback');
    phoneField.on('input', function(){
        var v = $(this).val();
        var parent = $(this).closest('.form-group');
        if(v.length === 0){
            phoneFb.hide(); parent.removeClass('has-error');
            return;
        }
        if(/\D/.test(v)){
            phoneFb.text('Only digits are allowed.').show(); parent.addClass('has-error');
            return;
        }
        if(v.length !== 10){
            phoneFb.text('Phone must be exactly 10 digits.').show(); parent.addClass('has-error');
            return;
        }
        phoneFb.hide(); parent.removeClass('has-error');
    });

    var ytdField = $('#ytd_sales');
    var ytdFb = $('#ytd-feedback');
    ytdField.on('input', function(){
        var v = $(this).val();
        var parent = $(this).closest('.form-group');
        if(v.length === 0){ ytdFb.hide(); parent.removeClass('has-error'); return; }
        if(/[^0-9\.]/.test(v)){
            ytdFb.text('Only numbers and a single decimal point are allowed.').show(); parent.addClass('has-error'); return;
        }
        if((v.match(/\./g) || []).length > 1){
            ytdFb.text('Only one decimal point is allowed.').show(); parent.addClass('has-error'); return;
        }
        if(v.length > 10){
            ytdFb.text('Maximum length is 10 characters.').show(); parent.addClass('has-error'); return;
        }
        ytdFb.hide(); parent.removeClass('has-error');
    });
});
</script>

</body>
</html>
