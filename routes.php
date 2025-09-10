<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'Home_controller/index'; // 🔑 Better to have a home page
$route['paypal/capture/(:any)'] = 'paypal/capture/$1';
$route['paypal/create'] = 'paypal/create';
$route['stripe/create-payment-intent'] = 'Stripe/create_payment_intent';
// Stripe payment routes
$route['stripe/create'] = 'Stripe/create'; // Create PaymentIntent
$route['stripe/capture/(:any)'] = 'Stripe/capture/$1'; // Capture paymentIntent by ID
$route['stripe/store-transaction'] = 'Stripe/storeStripeTransaction'; // Store transaction
$route['my-stripe'] = "StripeController/create_checkout_session";

$route['stripePost']['post'] = "StripeController/stripePost";
$route['payment'] = 'Payment_controller/success';
// Admin routes
$route['adminlogin'] = 'Admin_Login_contorllers/login';
$route['adminlogin/authenticate'] = 'Admin_Login_contorllers/authenticate';
$route['adminlogout'] = 'Logout_contorllers/logout';

// User routes
$route['userlogin'] = 'User_login_controller/login';
$route['userlogin/authenticate'] = 'User_login_controller/authenticate';
$route['userlogout'] = 'User_logout_conteoller/logout';

$route['register'] = 'Register_controller/index';
$route['register/save'] = 'Register_controller/save';

$route['userproduct'] = 'User_product_controller/view';

// $route['userproduct'] = 'User_product_controller/view';

$route['userdata'] = 'User_data_controller/view';
$route['user/toggle_status'] = 'User_data_controller/toggle_status';

$route['product/toggle_status'] = 'Product_controllers/toggle_status';


// Dashboard or products
$route['dashboard'] = 'Home_controller/index'; // Or your user dashboard
$route['dashboard/product'] = 'Product_controllers/view';

// Fallback
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
$route['productedit/(:num)'] = 'Product_edit_controller/edit/$1';
$route['userdelete/(:num)'] = 'User_delete_controller/delete/$1';
$route['deleteproduct/(:num)'] = 'Delete_Product_controller/delete/$1';

$route['addproduct'] = 'Add_Product_contorllers/index';
$route['addproduct/save'] = 'Add_Product_contorllers/save';

$route['productedit/(:num)/update'] = 'Product_edit_controller/update/$1';
$route['productedit/(:num)/update'] = 'Product_edit_controller/update/$1';
$route['product/view/(:num)'] = 'Product_view_controller/view/$1';
$route['useredit/(:num)'] = 'User_Edit_controller/edit/$1';
$route['useredit/(:num)/update'] = 'User_Edit_controller/update/$1';

$route['edituser/(:num)'] = 'Edit_user_controller/edit/$1';
$route['edituser/(:num)/update'] = 'Edit_user_controller/update/$1';

$route['user/cart'] = 'Cart_controller/view';
$route['cart/place'] = 'Cart_controller/place_order';// Route for orders
$route['orders/place_order_ajax'] = 'Order_controller/place_order_ajax';

$route['orders/place'] = 'Order_controller/success';
$route['orders/save'] = 'Order_controller/save';


$route['adminorders'] = 'Admin_orders_controller/success';

$route['adminorder/toggle_status'] = 'Admin_orders_controller/toggle_status';

?>