<?php
require_once '../../lib/config.inc.php';
require_once '../../lib/app.inc.php';

//* Check permissions for module
$app->auth->check_module_permissions('sites');
/*echo '<pre>';
print_r($_SESSION['s']['user']);
echo '</pre>';*/

$sql = "SELECT * FROM web_domain where type='vhost' or type='subdomain' order by domain";
$sites = $app->db->queryAllRecords($sql);

$username = isset($sites[0]['domain'])?$sites[0]['domain']:'ispconfig';
$email = 'no-reply@'.(isset($sites[0]['domain'])?$sites[0]['domain']:'ispconfig.com');
?>
<head>
    	
    <!-- Add your CSS files here -->
    <link rel="stylesheet" href="aioa/bootstrap.min.css" type="text/css" />
    <link rel="stylesheet" href="aioa/style.css" type="text/css" />
    <!-- Existing CSS from Google Fonts and inline styles -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap');
        body{
            font-family: "Roboto", sans-serif;
        }
        h1{
            font-family: "Rubik", sans-serif;
        }
        .aioa-cancel-button {
            text-decoration: none;
            display: inline-block;
            vertical-align: middle;
            border: 2px solid #420083;
            border-radius: 4px;
            background-color: #420083;
            box-shadow: 0px 0px 2px 0px #333333;
            color: #ffffff;
            text-align: center;
            box-sizing: border-box;
            padding: 10px;
        }
        .aioa-cancel-button:hover {
            border-color: #420083;
            background-color: white;
            box-shadow: 0px 0px 2px 0px #333333;
            color:black;
        }
        .aioa-cancel-button:hover .mb-text {
            color: #420083;
        }
        .aioa-settings-panel .icon input[type=radio] +label{
            width: 130px;
            height: 130px;
            padding: 10px !important;
            text-align: center;
            background-color: #f7f9ff;
            outline: 4px solid #f7f9ff;
            outline-offset: -4px;
            border-radius: 10px;
            background: #420083;
        }
        #loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            justify-content: center;
            align-items: center;
        }
        .spinner {
            border: 8px solid #f3f3f3;
            border-top: 8px solid #3498db;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 2s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .header-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .header-content img {
            max-width: 510px; /* Adjust image size */
            height: auto;
        }
        /* Rest of your styles */
        .all-in-one-accessibility-wrap .accessibility-settings .all-one-accessibility-form .icon-size-wrapper .option, .all-in-one-accessibility-wrap .accessibility-settings .all-one-accessibility-form .icon-type-wrapper .option {
            width: 130px;
            height: 130px;
            padding: 10px !important;
            text-align: center;
            background-color: #420083;
            outline: 4px solid #fff;
            outline-offset: -4px;
            border-radius: 10px;
        }
        .all-in-one-accessibility-wrap .accessibility-settings .all-one-accessibility-form {
            margin: 0 auto 40px;
            border-radius: 19px;
            background: #e9efff;
            padding: 48px 22px 13px 98px;
        }
    </style>
    <title></title>
</head>
<div class="panel panel-default aioa-settings-panel">
    <div class="panel-body">
        <input type="hidden" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" />
        <input type="hidden" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" />
        <div class="shopify-wrap-block">
            <div class="container">
                <div class="set-width">
                    <div class="all-in-one-accessibility-wrap">
                        <div class="accessibility-settings">
                            <div class="all-one-accessibility-form">
                                <div class="all-one-accessibility-form-inner">
                                    <form id="widget-form" name="widget-form" class="form-controler">
                                        <div class="mb-3 row">
                                            <div class="col-sm-12">
                                                <div class="header-content">
                                                    <h1 class="mb-0 text-black">
                                                        <img src="aioa/images/all-in-one-accessibility-logo.svg" alt="All in One Accessibility - Skynet Technologies">
                                                    </h1>
                                                </div>
                                                <div class="form-text">
                                                    <B>NOTE: Currently, All in One Accessibility is dedicated to enhancing accessibility
                                                        specifically for websites and online stores.</B>
                                                </div>
                                                 <div class="mb-3 row " id="colorcode_html">
                                    <h3 class="col-sm-3 col-form-label">Website:</h3>
                                    <div class="col-sm-9">
                                          <select class="form-select"  style="height:auto" name="websites" id="websites" onchange="selectWebsite()" aria-label="Select Websites"><?php foreach($sites as $sk => $sv){
                                          ?> <option value="<?php echo $sv['domain'];?>"><?php echo $sv['domain'];?></option><?php
                                          }?>
                                                    </select>
                                                    <p class="form-text " id="error_message">Please select the website which you would like to use All in One Accessibility and follow the below steps.</p>
                                                    </div>
                                </div>
                                <div class="mb-3 row">
                                <div class="aioa_dashboard-copy-widget-code card-new">
			    <div class="card-body-new">
				<div class="mb-3 col-form-label">Copy the code and insert it into website footer</div>
				<div class="mb-3 aioa_dashboard-widget-code">
				    <div class="aioa_dashboard-widget-code-copy-btn"></div>
				    <pre id="aio_advance_code" style="font-size: 1.5rem;margin: 0;padding: 1rem 5rem 1rem 1rem;white-space: break-spaces;word-break: break-all;">&lt;script&gt;setTimeout(() =&gt; { let aioa_script_tag = document.createElement("script"); aioa_script_tag.src = "https://www.skynettechnologies.com/accessibility/js/all-in-one-accessibility-js-widget-minify.js?colorcode=#420083&amp;token=&amp;position=bottom_right";  aioa_script_tag.id = "aioa-adawidget";aioa_script_tag.defer="true"; document.getElementsByTagName("body")[0].appendChild(aioa_script_tag); }, 3000);&lt;/script&gt;</pre>
				    <pre id="aio_normal_code" class="hide"  style="font-size: 1.5rem;margin: 0;padding: 1rem 5rem 1rem 1rem;white-space: break-spaces;word-break: break-all;">&lt;script id="aioa-adawidget" src="https://www.skynettechnologies.com/accessibility/js/all-in-one-accessibility-js-widget-minify.js?colorcode=#420083&amp;token=&amp;position=bottom_right" defer&gt;&lt;/script&gt;</pre>
				</div>
				<div class="aioa_dashboard-widget-code-toggle-header">
				    <div class="aioa_dashboard-widget-code-toggle">
					<div class="form-check">
					    <input type="checkbox" id="aio-code-switch" class="form-check-input" checked="" aria-checked="true">
					    <label title="" for="code-switch" class="form-check-label">Advance Code</label>
					</div>
				    </div>
				</div>
			    </div>
			</div>
 
                               
                                                <B>  <p class="form-text" id="upgrade_html_notes">Please <a
                                                            href="https://ada.skynettechnologies.us/trial-subscription" target="_blank">Upgrade</a>
                                                        to full
                                                        version of All in One Accessibility Pro with 10 days free trial</p></B>
                                            </div>
                                        </div>
                                        <div class="mb-3 row ">

                                        </div>
                                </div>
                                <div class="mb-3 row d-none" id="license_key_html">
                                    <label for="inputPassword" class="col-sm-3 col-form-label">License Key required for full
                                        version:</label>
                                    <div class="col-sm-9">
                                        <input type="text" name="license_key" class="form-control" id="license_key" value=""
                                               onkeyup="mylicensekey()" />

                                        <p class="form-text " id="error_message">Please enter valid License Key</p>
                                    </div><br>
                                </div>
                                <div class="mb-3 row " id="colorcode_html">
                                    <h3 class="col-sm-3 col-form-label">Hex color code:</h3>
                                    <div class="col-sm-9">
                                        <input type="text" name="colorcode"  style="height:auto" class="form-control" id="colorcode" value="" />
                                        <div class="form-text">You can customize the ADA Widget color. For example: FF5733</div>
                                    </div>
                                </div>
                                <div class="icon-custom-position-wrapper mb-3 row">
                                    <div class="col-sm-12 mb-4">
                                        <label class="custom-switcher ">
                          <span class="custom-switcher_right">
                            <input type="checkbox" id="custom-position-switcher" class="custom-switcher_inp_2"
                                   value="1" />
                            <span class="custom-switcher_body" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                  title="Toggle to override <Top Left> position" data-bs-custom-class="switcher-tooltip">
                            </span>
                            <span class="custom-switcher_label">Enable precise accessibility widget icon position:</span>
                          </span>
                                        </label>
                                        <div class="custom-position-controls hide">
                                            <div class="row">
                                                <div class="col-auto">
                                                    <div class="input-group mb-3">
                                                        <input type="number"  style="height:auto;border-bottom-right-radius: 0px;
    border-top-right-radius: 0px;"  min="0" max="250" class="form-control" id="custom_position_x_value"
                                                               aria-label="Value in pixels" aria-describedby="pos-value-input_1" oninput="this.value = Math.min(Math.max(this.value, 0), 250)" />
                                                        <span class="input-group-text"  style="height:auto"  id="pos-value-input_1">PX</span>
                                                    </div>
                                                </div>
                                                <div class="col-auto">
                                                    <select class="form-select"  style="height:auto" name="custom_position_x_direction" aria-label="Default select example">
                                                        <option selected value="cust-pos-to-the-right">To the right</option>
                                                        <option value="cust-pos-to-the-left">To the left</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-auto">
                                                    <div class="input-group mb-3">
                                                        <input type="number"  style="height:auto;border-bottom-right-radius: 0px;
    border-top-right-radius: 0px;"  min="0" max="250" class="form-control" id="custom_position_y_value"
                                                               aria-label="Value in pixels" aria-describedby="pos-value-input_2" oninput="this.value = Math.min(Math.max(this.value, 0), 250)"/>
                                                        <span class="input-group-text"  style="height:auto"  id="pos-value-input_2">PX</span>
                                                    </div>
                                                </div>
                                                <div class="col-auto">
                                                    <select class="form-select"  style="height:auto" name="custom_position_y_direction" aria-label="Default select example">
                                                        <option selected value="cust-pos-to-the-lower">To the bottom</option>
                                                        <option value="cust-pos-to-the-upper">To the top</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="description">0 - 250px are permitted values</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3 row widget-position" id="position_html">
                                    <label class="fcol-sm-3 col-form-label">Where would you like to place the accessibility icon on your
                                        site?
                                    </label>
                                    <div class="col-sm-12 three-col">
                                        <div
                                            class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                            <input type="radio" id="edit-position-top-left" name="position" value="top_left"
                                                   class="form-radio" />

                                            <label for="edit-position-top-left" class="option">Top left</label>
                                        </div>
                                        <div
                                            class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                            <input type="radio" id="edit-position-top-center" name="position" value="top_center"
                                                   class="form-radio" />

                                            <label for="edit-position-top-center" class="option">Top Center</label>
                                        </div>
                                        <div
                                            class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                            <input type="radio" id="edit-position-top-right" name="position" value="top_right"
                                                   class="form-radio" />

                                            <label for="edit-position-top-right" class="option">Top Right</label>
                                        </div>
                                        <div
                                            class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                            <input type="radio" id="edit-position-middel-left" name="position" value="middel_left"
                                                   class="form-radio" />

                                            <label for="edit-position-middel-left" class="option">Middle left</label>
                                        </div>
                                        <div
                                            class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                            <input type="radio" id="edit-position-middel-right" name="position" value="middel_right"
                                                   class="form-radio" />

                                            <label for="edit-position-middel-right" class="option">Middle Right</label>
                                        </div>
                                        <div
                                            class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                            <input type="radio" id="edit-position-bottom-left" name="position" value="bottom_left"
                                                   class="form-radio" />

                                            <label for="edit-position-bottom-left" class="option">Bottom left</label>
                                        </div>
                                        <div
                                            class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                            <input type="radio" id="edit-position-bottom-center" name="position" value="bottom_center"
                                                   class="form-radio" />

                                            <label for="edit-position-bottom-center" class="option">Bottom Center</label>
                                        </div>
                                        <div
                                            class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                            <input type="radio" id="edit-position-bottom-right" checked="" name="position"
                                                   value="bottom_right" class="form-radio" />

                                            <label for="edit-position-bottom-right" class="option">Bottom Right</label>
                                        </div>
                                    </div>
                                </div>
                                <!-- widget icon size -->

                                <h3>Select Widget Size:</h3>
                                <div class="form-radios  mb-3">
                                    <div class="form-radio-item">
                                        <input data-drupal-selector="edit-widget-size-regularsize" aria-describedby="edit-widget-size--description"  type="radio" id="edit-widget-size-regularsize" name="widget_size" value="0" checked="checked" class="form-radio form-boolean form-boolean--type-radio" wfd-id="id15">
                                        <label for="edit-widget-size-regularsize" class="form-item__label option">Regular Size</label>
                                    </div>
                                    <div class="form-radio-item">
                                        <input data-drupal-selector="edit-widget-size-oversize" aria-describedby="edit-widget-size--description" type="radio" id="edit-widget-size-oversize" name="widget_size" value="1" class="form-radio form-boolean form-boolean--type-radio" wfd-id="id16">
                                        <label for="edit-widget-size-oversize" class="form-item__label option">Oversize</label>
                                    </div>
                                    <div style="font-size: small;" id="edit-widget-size--wrapper--description" data-drupal-field-elements="description" class="fieldset__description">It only works on desktop view.</div>
                                </div>

                                <div class="icon-type-wrapper row " id="select_icon_type">
                                    <label class="fcol-sm-12 col-form-label" style="margin-left: -10.500px; margin-right: -10.500px;">Select icon type:</label>
                                    <div class="col-sm-12" style=" margin-right: -15px;">
                                        <div class="row"><?php
                                        for($icon=1; $icon<=29;$icon++) { 
                                        ?><div class="col-auto mb-30">
                                                <div
                                                    class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                    <input type="radio" id="edit-type-<?php echo $icon;?>" <?php echo ($icon==1)?'checked':null; ?> name="aioa_icon_type"
                                                           value="aioa-icon-type-<?php echo $icon;?>" class="form-radio" />
                                                    <label for="edit-type-<?php echo $icon;?>" class="option">
                                                        <img src="aioa/images/aioa-icon-type-<?php echo $icon;?>.svg"
                                                             width="65" height="65" style="height: 65px;" />
                                                        <span class="visually-hidden">Type <?php echo $icon;?></span>
                                                    </label>
                                                </div>
                                            </div><?php 
                                            } ?></div>
                                    </div>

                                    <div class="icon-custom-size-wrapper mb-3 row">
                                        <div class="col-sm-12">
                                            <label class="custom-switcher ">
                          <span class="custom-switcher_right">
                            <input type="checkbox" id="custom-size-switcher" class="custom-switcher_inp_2" value="1" />
                            <span class="custom-switcher_body" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                  title="Toggle to override selected size" data-bs-custom-class="switcher-tooltip">
                            </span>
                            <span class="custom-switcher_label">Enable icon custom size:</span>
                          </span>
                                            </label>
                                            <div class="custom-size-controls hide">
                                                <div class="row">

                                                </div>
                                                <div class="col-auto controls ms-0">
                                                    <label for="exact-icon-size" class="form-label">Select exact icon size:</label>
                                                    <div class="input-group mb-2" style="max-width: 194px;">
                                                        <input type="number" class="form-control"  style="height:auto"  id="widget_icon_size_custom" name="widget_icon_size_custom" oninput="this.value = Math.min(Math.max(this.value, 0), 150)" value="" min="20" max="150" aria-label="Value in pixels" aria-describedby="size-value-input_1" />
                                                        <span class="input-group-text"  style="height:auto"  id="size-value-input_1">PX</span>
                                                    </div>
                                                    <div class="description">20 - 150px are permitted values</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="icon-size-wrapper widget-icon row " id="select_icon_size">
                                    <label class="fcol-sm-12 col-form-label">Select icon size for Desktop: </label>

                                    <div class="col-sm-12" style="padding-right: calc(var(--bs-gutter-x)* .2);padding-left: calc(var(--bs-gutter-x)* .2);">
                                        <div class="row">
                                            <div class="col-auto mb-30">
                                                <div
                                                    class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                    <input type="radio" id="edit-size-big" name="aioa_icon_size" value="aioa-big-icon"
                                                           class="form-radio" />
                                                    <label for="edit-size-big" class="option">
                                                        <img src="aioa/images/aioa-icon-type-1.svg"
                                                             width="75" height="75" style="height: 75px;"  class="iconimg"/>
                                                        <span class="visually-hidden">Big</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-auto mb-30">
                                                <div
                                                    class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                    <input type="radio" id="edit-size-medium" checked="" name="aioa_icon_size"
                                                           value="aioa-medium-icon" class="form-radio" />
                                                    <label for="edit-size-medium" class="option">
                                                        <img src="aioa/images/aioa-icon-type-1.svg"
                                                             width="65" height="65" style="height: 65px;"  class="iconimg"/>
                                                        <span class="visually-hidden">Medium</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-auto mb-30">
                                                <div
                                                    class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                    <input type="radio" id="edit-size-default" name="aioa_icon_size" value="aioa-default-icon"
                                                           class="form-radio" />
                                                    <label for="edit-size-default" class="option">
                                                        <img src="aioa/images/aioa-icon-type-1.svg"
                                                             width="55" height="55" style="height: 55px;"  class="iconimg"/>
                                                        <span class="visually-hidden">Default</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-auto mb-30">
                                                <div
                                                    class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                    <input type="radio" id="edit-size-small" name="aioa_icon_size" value="aioa-small-icon"
                                                           class="form-radio" />
                                                    <label for="edit-size-small" class="option">
                                                        <img src="aioa/images/aioa-icon-type-1.svg"
                                                             width="45" height="45" style="height: 45px;"  class="iconimg"/>
                                                        <span class="visually-hidden">Small</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-auto mb-30">
                                                <div
                                                    class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                    <input type="radio" id="edit-size-extra-small" name="aioa_icon_size"
                                                           value="aioa-extra-small-icon" class="form-radio" />
                                                    <label for="edit-size-extra-small" class="option">
                                                        <img src="aioa/images/aioa-icon-type-1.svg"
                                                             width="35" height="35" style="height: 35px;"   class="iconimg"/>
                                                        <span class="visually-hidden">Extra Small</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="icon-size-wrapper row" style="display: none">
                                    <label class="fcol-sm-12 col-form-label">Select icon size for mobile: </label>
                                    <div class="col-sm-12">
                                        <div class="row">
                                            <div class="col-auto mb-30">
                                                <div
                                                    class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                    <input type="radio" id="edit-size-big" name="aioa_icon_size_mb" value="aioa-big-icon-mb"
                                                           class="form-radio" />
                                                    <label for="edit-size-big" class="option">
                                                        <img src="aioa/images/aioa-icon-type-1.svg"
                                                             width="75" height="75" />
                                                        <span class="visually-hidden">Big</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-auto mb-30">
                                                <div
                                                    class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                    <input type="radio" id="edit-size-medium" checked="" name="aioa_icon_size_mb"
                                                           value="aioa-medium-icon-mb" class="form-radio" />
                                                    <label for="edit-size-medium" class="option">
                                                        <img src="aioa/images/aioa-icon-type-1.svg"
                                                             width="65" height="65" />
                                                        <span class="visually-hidden">Medium</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-auto mb-30">
                                                <div
                                                    class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                    <input type="radio" id="edit-size-default" name="aioa_icon_size_mb"
                                                           value="aioa-default-icon-mb" class="form-radio" />
                                                    <label for="edit-size-default" class="option">
                                                        <img src="aioa/images/aioa-icon-type-1.svg"
                                                             width="55" height="55" />
                                                        <span class="visually-hidden">Default</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-auto mb-30">
                                                <div
                                                    class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                    <input type="radio" id="edit-size-small" name="aioa_icon_size_mb" value="aioa-small-icon-mb"
                                                           class="form-radio" />
                                                    <label for="edit-size-small" class="option">
                                                        <img src="aioa/images/aioa-icon-type-1.svg"
                                                             width="45" height="45" />
                                                        <span class="visually-hidden">Small</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-auto mb-30">
                                                <div
                                                    class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                    <input type="radio" id="edit-size-extra-small" name="aioa_icon_size_mb"
                                                           value="aioa-extra-small-icon-mb" class="form-radio" />
                                                    <label for="edit-size-extra-small" class="option">
                                                        <img src="aioa/images/aioa-icon-type-1.svg"
                                                             width="35" height="35"  />
                                                        <span class="visually-hidden">Extra Small</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="save-changes-btn">
                                    <button type="button" id="submit" onclick="f1()" class="btn btn-primary" style="background-color: #420083;">Save Changes</button>
                                    <div class="mt-3 row " id="save-changes-success">
                                        <div class="col-sm-12">
                                            <div class="form-text">It may take a few seconds for changes to appear on your website. If you
                                                don't see the changes, try clearing your browser cache or checking in a private browsing window.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </form>
                                <div id="loader">
                                    <div class="spinner"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>

    /*const urlParams = new URLSearchParams(window.location.search);*/
    var domain = document.getElementById('websites').value;

    // Fetch the username and user email from the DOM
    var usernameElement = document.getElementById('username');
    var useremailElement = document.getElementById('email');
    // Ensure both elements exist before accessing their innerHTML
    var username = usernameElement ? usernameElement.value : '';
    var useremail = useremailElement ? useremailElement.value : '';

    // You can use these values for further logic if needed
    if (domain) {
        // Additional logic if needed based on the domain
    }
    function selectWebsite(){
        var domain=document.getElementById('websites').value;
        if(domain!=undefined){
            username=domain;
            useremail='no-reply@'+domain;            
            showLoader();            
            var domain_name = domain;
            fetchSettings(domain_name);
            website_name = btoa(domain_name);
            fetchApiResponse(domain_name);
            fetchApiData(website_name);
            Promise.all([fetchApiResponse(domain_name), fetchApiData(website_name)]).then(() => {
                hideLoader(); // Hide the loader once both functions complete
            }).catch(error => {
                // Handle any errors
                console.error("Error during API fetch:", error);
                hideLoader(); // Ensure loader is hidden even in case of an error
            });
        }
        console.log(domain, username, useremail);
    
    }

    function fetchApiData(website_name) {

        var packageType = "free-widget";
        var arrDetails = {
            'name': username,
            'email': useremail,
            'company_name': '',
            'website': website_name,
            'package_type': packageType,
            'start_date': new Date().toISOString(),
            'end_date': '',
            'price': '',
            'discount_price': '0',
            'platform': 'CMSMadeSimple',
            'api_key': '',
            'is_trial_period': '',
            'is_free_widget': '1',
            'bill_address': '',
            'country': '',
            'state': '',
            'city': '',
            'post_code': '',
            'transaction_id': '',
            'subscr_id': '',
            'payment_source': ''
        };

        const apiUrl = "https://ada.skynettechnologies.us/api/get-autologin-link-new";

        // Prepare the POST request
        fetch(apiUrl, {
            method: "POST",
            headers: {
                "Content-Type": "application/json" // Specify the content type
            },
            body: JSON.stringify({ website: website_name }) // Pass the encoded domain name in the request body
        })
            .then(response => {
                // Check if the response is okay (status code 200)
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json(); // Parse the JSON response
            })
            .then(result => {
                // Log the result to check the response structur

                // Check if the response contains a valid link
                if (result && result.link) {
                    console.log("Autologin Link:", result.link);  // Log the link
                } else {
                    console.error("Invalid response or missing link.");
                    const secondApiUrl = "https://ada.skynettechnologies.us/api/add-user-domain";

                    // Send the details to the second API
                    fetch(secondApiUrl, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json" // Specify the content type
                        },
                        body: JSON.stringify(arrDetails) // Pass the array data to the second API
                    })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`HTTP error! Status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            // Handle the response from the add-user-domain API (success/failure)
                            if (data.success) {
                            } else {
                                console.error("Error adding user domain.");
                            }
                        })
                        .catch(error => {
                            console.error("Error sending data to add-user-domain API:", error);
                        })
                        .finally(() => {
                            // Hide loader after fetching data is complete (success or error)
                            hideLoader();
                        });
                }
            })
            .catch(error => {
                console.error("Error fetching API:", error); // Log any errors
            });
    }


    //end auto login api
    const defaultSettings = {
        widget_position: "bottom_right",
        widget_color_code: "#861818",
        widget_icon_type: "aioa-icon-type-1",
        widget_icon_size: "aioa-small-icon",
    };

    // Load settings from sessionStorage or cookies

    

    // Function to update the domain name on dropdown change


    // Function to fetch API response using POST
    function fetchApiResponse(domain_name) {
        const apiUrl = "https://ada.skynettechnologies.us/api/widget-settings";
        fetch(apiUrl, {
            method: "POST",
            headers: {
                "Content-Type": "application/json" // Specify the content type
            },
            body: JSON.stringify({ website_url: domain_name }) // Pass the domain name in the request body
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json(); // Parse the JSON response
            })
            .then((result) => {
                // Check if result and result.Data are valid
                if (result && result.Data && Object.keys(result.Data).length > 0) {

                    const settings = {
                        widget_position: result.Data.widget_position || defaultSettings.widget_position,
                        widget_color_code: result.Data.widget_color_code || defaultSettings.widget_color_code,
                        widget_icon_type: result.Data.widget_icon_type || defaultSettings.widget_icon_type,
                        widget_icon_size: result.Data.widget_icon_size || defaultSettings.widget_icon_size,
                        widget_size: result.Data.widget_size || defaultSettings.widget_size,
                        widget_icon_size_custom: result.Data.widget_icon_size_custom || defaultSettings.widget_icon_size_custom,
                        widget_position_top: result.Data.widget_position_top || 0,
                        widget_position_bottom: result.Data.widget_position_bottom || 0,
                        widget_position_left: result.Data.widget_position_left || 0,
                        widget_position_right: result.Data.widget_position_right || 0,
                    };

                    populateSettings(settings);
                    // You can process the settings here or pass them to another function
                } else {

                }
            })
            .catch(error => {
                console.error("Error fetching API:", error);
                // Handle error scenarios like invalid response or network issues
            });
    }
    function fetchSettings(domain_name) {

        const requestOptions = {
            method: "POST",
            redirect: "follow"
        };

        fetch(`https://ada.skynettechnologies.us/api/widget-settings?website_url=${domain_name}`, requestOptions)
            .then((response) => {
                if (!response.ok) {
                    throw new Error("Network response was not ok");
                }
                return response.json(); // Parse JSON response
            })
            .then((result) => {
                // Check if result and result.Data are valid
                if (result && result.Data && Object.keys(result.Data).length > 0) {
                    console.log("Widget settings fetched:", result.Data);
                } else {

                }
            })
            .catch((error) => {
                console.error("Error fetching widget settings:", error);
                alert("Failed to fetch settings. Using default values.");

            })
            .finally(() => {
                // Hide loader after fetching data is complete (success or error)
                hideLoader();
            });


    }

    // Populate form fields with settings
    function populateSettings(settings) {
        const colorField = document.getElementById("colorcode");
        if (colorField) {
            colorField.value = settings.widget_color_code;
        }
        const typeOptions = document.querySelectorAll('input[name="aioa_icon_type"]');

        typeOptions.forEach((option) => {
            if (option.value === settings.widget_icon_type) {
                option.checked = true;
            }
        });

        const sizeOptions = document.querySelectorAll('input[name="aioa_icon_size"]');
        sizeOptions.forEach((option) => {
            if (option.value === settings.widget_icon_size) {
                option.checked = true;
            }
        });

        const iconImg = `aioa/images/${settings.widget_icon_type}.svg`;
        $(".iconimg").attr("src", iconImg);

        const widget_icon_size_custom = document.getElementById("widget_icon_size_custom");
        if (widget_icon_size_custom) {
            widget_icon_size_custom.value = settings.widget_icon_size_custom;
        }
        const positionRadio = document.querySelector(`input[name="position"][value="${settings.widget_position}"]`);
        if (positionRadio) {
            positionRadio.checked = true;
        }
        const widget_size = document.querySelector(`input[name="widget_size"][value="${settings.widget_size}"]`);
        if (widget_size) {
            widget_size.checked = true;
        }

        // Set custom position fields
        // Set custom position for X-axis (Horizontal)
        const customPositionXField = document.getElementById("custom_position_x_value");
        const xDirectionSelect = $(".custom-position-controls select")[0]; // Select first dropdown for X axis
        if (customPositionXField && xDirectionSelect) {
            if (settings.widget_position_right > 0) {
                customPositionXField.value = settings.widget_position_right;
                xDirectionSelect.value = "cust-pos-to-the-right";
            } else if (settings.widget_position_left > 0) {
                customPositionXField.value = settings.widget_position_left;
                xDirectionSelect.value = "cust-pos-to-the-left";
            } else {
                customPositionXField.value = 0;
                xDirectionSelect.value = "cust-pos-to-the-right"; // Default direction
            }
        }

        // Set custom position fields for Y-axis
        const customPositionYField = document.getElementById("custom_position_y_value");
        const yDirectionSelect = $(".custom-position-controls select")[1]; // Select second dropdown for Y axis
        if (customPositionYField && yDirectionSelect) {
            if (settings.widget_position_bottom > 0) {
                customPositionYField.value = settings.widget_position_bottom;
                yDirectionSelect.value = "cust-pos-to-the-lower";
            } else if (settings.widget_position_top > 0) {
                customPositionYField.value = settings.widget_position_top;
                yDirectionSelect.value = "cust-pos-to-the-upper";
            } else {
                customPositionYField.value = 0;
                yDirectionSelect.value = "cust-pos-to-the-lower"; // Default direction
            }
        }
    }


    // Fetch settings when the page loads
    window.onload = function () {
        selectWebsite();
    };

    // Show loader function
    function showLoader() {
        var loader = document.getElementById('loader');
        if (loader) {
            loader.style.display = 'flex'; // Show loader
        }
    }

    // Hide loader function
    function hideLoader() {
        var loader = document.getElementById('loader');
        if (loader) {
            loader.style.display = 'none'; // Hide loader
        }
    }

    $(document).ready(function () {


        // Custom Switchers
        $("#custom-position-switcher").click(function () {
            $(".custom-position-controls").toggleClass("hide");
            $(".widget-position").toggleClass("hide");

        });
        $("#custom-size-switcher").click(function () {
            $(".custom-size-controls").toggleClass("hide");
            $(".widget-icon").toggleClass("hide");
        });
        $("#aio-code-switch").click(function () {
    		var aio_code_switch = $(this).is(":checked") ? 1 : 0; // Update the value
	    if (aio_code_switch === 1) {
		$("#aio_advance_code").removeClass("hide");
		$("#aio_normal_code").addClass("hide");
	    } else {
		$("#aio_advance_code").addClass("hide");
		$("#aio_normal_code").removeClass("hide");
	    }
	}); 
    });

    const sizeOptions = document.querySelectorAll('input[name="aioa_icon_size"]');
    const sizeOptionsImg = document.querySelectorAll('input[name="aioa_icon_size"] + label img');
    const typeOptions = document.querySelectorAll('input[name="aioa_icon_type"]');
    const positionOptions = document.querySelectorAll('input[name="position"]');
    const custSizePreview = document.querySelector(".custom-size-preview img");
    const custSizePreviewLabel = document.querySelector(".custom-size-preview .value span");

    // Set default value to custom position inputs
    var positions = {
        top_left: [20, 20],
        middel_left: [20, 50],
        bottom_center: [50, 20],
        top_center: [50, 20],
        middel_right: [20, 50],
        bottom_right: [20, 20],
        top_right: [20, 20],
        bottom_left: [20, 20],
    };
    positionOptions.forEach((option) => {
        var ico_position = document.querySelector('input[name="position"]:checked').value;
        document.getElementById("custom_position_x_value").value = positions[ico_position][0];
        document.getElementById("custom_position_y_value").value = positions[ico_position][1];
        option.addEventListener("click", (event) => {
            var ico_position = document.querySelector('input[name="position"]:checked').value;
            document.getElementById("custom_position_x_value").value = positions[ico_position][0];
            document.getElementById("custom_position_y_value").value = positions[ico_position][1];
        });
    });

    // Set icon on type select
    typeOptions.forEach((option) => {
        option.addEventListener("click", (event) => {
            var ico_type = document.querySelector('input[name="aioa_icon_type"]:checked').value;

            sizeOptionsImg.forEach((option2) => {
                option2.setAttribute("src", "aioa/images/" + ico_type + ".svg");
            });
            custSizePreview.setAttribute("src", "aioa/images/" + ico_type + ".svg");
        });
    });

    // Set icon on size select
    sizeOptions.forEach((option) => {
        var ico_size_value = document
            .querySelector('input[name="aioa_icon_size"]:checked + label img')
            .getAttribute("width");

        // Set default value to custom size input
        const widget_icon_size_custom = document.getElementById("widget_icon_size_custom");
        document.getElementById("widget_icon_size_custom").value = widget_icon_size_custom;


        option.addEventListener("click", (event) => {
            var ico_width = document
                .querySelector('input[name="aioa_icon_size"]:checked + label img')
                .getAttribute("width");
            var ico_height = document
                .querySelector('input[name="aioa_icon_size"]:checked + label img')
                .getAttribute("height");
            custSizePreview.setAttribute("width", ico_width);
            custSizePreview.setAttribute("height", ico_height);
            document.getElementById("widget_icon_size_custom").value = ico_width;
            custSizePreviewLabel.innerHTML = ico_width;
        });
    });

    // Set icons size on input change
    document.getElementById("widget_icon_size_custom").addEventListener("input", function () {
        var ico_size_value = document.getElementById("widget_icon_size_custom").value;
        if (ico_size_value >= 20 && ico_size_value <= 150) {
            custSizePreview.setAttribute("width", ico_size_value);
            custSizePreview.setAttribute("height", ico_size_value);
            custSizePreviewLabel.innerHTML = ico_size_value;
        }
        //   if (ico_size_value < 20) {
        //     custSizePreview.setAttribute("width", 20);
        //     custSizePreview.setAttribute("height", 20);
        //     custSizePreviewLabel.innerHTML = 20;
        //   }
        //   if (ico_size_value > 150) {
        //     custSizePreview.setAttribute("width", 150);
        //     custSizePreview.setAttribute("height", 150);
        //     custSizePreviewLabel.innerHTML = 150;
        //   }
    });




    <!-- API -->

    $('input[name="position"]').change(function () {
        var icon_position = document.querySelector('input[name="position"]:checked').value;
    });

    $('input[name="aioa_icon_type"]').change(function () {
        var icon_type = document.querySelector('input[name="aioa_icon_type"]:checked').value;
    });
    $('input[name="aioa_icon_size"]').change(function () {
        var icon_size = document.querySelector('input[name="aioa_icon_size"]:checked').value;
    });


    var colorcode = $("#colorcode").val();
    if (colorcode == "") {
        colorcode = "420083";
    }
    var icon_position = document.querySelector('input[name="position"]:checked').value;
    var icon_type = document.querySelector('input[name="aioa_icon_type"]:checked').value;
    var icon_size = document.querySelector('input[name="aioa_icon_size"]:checked').value;





    $('#license_key,#colorcode').change(function () {
        var license_key = $("#license_key").val();
        var colorcode = $("#colorcode").val();
        //var checkedValue = $('.messageCheckbox:checked').val();
    })
    $('input[name="position"]').change(function () {
        var icon_position = document.querySelector('input[name="position"]:checked').value;
    });
    // $('input[name="website"]').change(function () {
    //   var website_dropdown = document.querySelector('input[name="website"]:selected').value;

    // });


    $('input[name="aioa_icon_type"]').change(function () {
        var icon_type = document.querySelector('input[name="aioa_icon_type"]:checked').value;

    });
    $('input[name="aioa_icon_size"]').change(function () {
        var icon_size = document.querySelector('input[name="aioa_icon_size"]:checked').value;

    });





    // Set the initial server name and display it
    window.onload = function () {
        var server_name = domain
        document.getElementById('loader').style.display = 'flex';  // Show the loader
        // Hide the loader after 3 seconds (3000 milliseconds)
        setTimeout(function () {
            document.getElementById('loader').style.display = 'none';  // Hide the loader
        }, 3000);  // Delay in milliseconds
    };
    // Function to update the server name on dropdown change

    // Handle click event for custom position switcher
    let is_widget_custom_position = 0; // Initialize the variable

    $("#custom-position-switcher").click(function () {
        // Toggle between 1 and 0
        is_widget_custom_position = 1;

    });

    function f1() {
        var server_name = domain;
        document.getElementById('loader').style.display = 'flex';
        // Update settings
        var colorcode = $("#colorcode").val();
        var icon_position = document.querySelector('input[name="position"]:checked').value;
        var icon_type = document.querySelector('input[name="aioa_icon_type"]:checked').value;
        var icon_size = document.querySelector('input[name="aioa_icon_size"]:checked').value;
        var widget_size = document.querySelector('input[name="widget_size"]:checked').value;
        var widget_icon_size_custom = $("#widget_icon_size_custom").val();

        const custom_position_x = $("#custom_position_x_value").val() || 0; // Default to 0 if no value
        const custom_position_y = $("#custom_position_y_value").val() || 0;
        // Log the custom position values for debugging
        console.log("Custom Position X: " + custom_position_x);
        console.log("Custom Position Y: " + custom_position_y);
        const x_position_direction = $(".custom-position-controls select").eq(0).val();
        const y_position_direction = $(".custom-position-controls select").eq(1).val();
        // Log the position directions for debugging
        console.log("X Position Direction: " + x_position_direction);
        console.log("Y Position Direction: " + y_position_direction);

        // Initialize widget position values
        let widget_position_right = null;
        let widget_position_left = null;
        let widget_position_top = null;
        let widget_position_bottom = null;

        // Update widget position based on the selected directions
        if (x_position_direction === "cust-pos-to-the-right") {
            widget_position_right = custom_position_x;
        } else if (x_position_direction === "cust-pos-to-the-left") {
            widget_position_left = custom_position_x;
        }

        if (y_position_direction === "cust-pos-to-the-lower") {
            widget_position_bottom = custom_position_y;
        } else if (y_position_direction === "cust-pos-to-the-upper") {
            widget_position_top = custom_position_y;
        }

        console.log("Widget Position Right: " + widget_position_right);
        console.log("Widget Position Left: " + widget_position_left);
        console.log("Widget Position Top: " + widget_position_top);
        console.log("Widget Position Bottom: " + widget_position_bottom);

        var url = 'https://ada.skynettechnologies.us/api/widget-setting-update-platform';
        // var params = `u=${server_name}&widget_position=${icon_position}&widget_color_code=${colorcode}&widget_icon_type=${icon_type}&widget_icon_size=${icon_size}&widget_size=${widget_size}&widget_icon_size_custom=${widget_icon_size_custom}&widget_position_right=${widget_position_right}&widget_position_left=${widget_position_left}&widget_position_top=${widget_position_top}&widget_position_bottom=${widget_position_bottom}`;
        var params = `u=${server_name}&widget_position=${icon_position}&is_widget_custom_position=${is_widget_custom_position}&widget_color_code=${colorcode}&widget_icon_type=${icon_type}&widget_icon_size=${icon_size}&widget_size=${widget_size}&widget_icon_size_custom=${widget_icon_size_custom}&widget_position_right=${widget_position_right}&widget_position_left=${widget_position_left}&widget_position_top=${widget_position_top}&widget_position_bottom=${widget_position_bottom}`;
        // Create the request
        var xhr = new XMLHttpRequest();
        xhr.open('POST', url, true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onload = function () {
            // Hide the loader
            document.getElementById('loader').style.display = 'none';

            if (xhr.status === 200) {
                alert('Settings updated successfully!');
            } else {
                alert('Error: Unable to update settings. Please try again.');
                console.error('Error:', xhr.statusText);
            }
        };
        xhr.onerror = function () {
            document.getElementById('loader').style.display = 'none';
            alert('Request failed. Please check your network connection.');
        };
        // Send the request with parameters
        xhr.send(params);
    }
</script>

