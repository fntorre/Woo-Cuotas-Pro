<?php

class WCL_Loader {

    public function init() {

        require_once WCL_PATH . 'includes/class-wcl-admin.php';
        require_once WCL_PATH . 'includes/class-wcl-calculator.php';
        require_once WCL_PATH . 'includes/class-wcl-frontend.php';
        require_once WCL_PATH . 'includes/class-wcl-product-meta.php';
        require_once WCL_PATH . 'includes/class-wcl-category-rules.php';
        require_once WCL_PATH . 'includes/class-wcl-price-rules.php';

        new WCL_Admin();
        new WCL_Frontend();
        new WCL_Product_Meta();
        new WCL_Category_Rules();
        new WCL_Price_Rules();
    }
}
