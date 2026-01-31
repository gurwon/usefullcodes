
//commentfilter


function filter_persian_comments_advanced($approved, $commentdata) {
    $comment_content = $commentdata['comment_content'];
    
    // شمارش تعداد کاراکترهای فارسی
    preg_match_all('/[\x{0600}-\x{06FF}]/u', $comment_content, $matches);
    $persian_char_count = count($matches[0]);
    
    // حداقل تعداد کاراکترهای فارسی مورد نیاز
    $min_persian_chars = 5;
    
    // بررسی اینکه آیا کامنت حداقل تعداد کاراکتر فارسی را دارد
    if ($persian_char_count < $min_persian_chars) {
        wp_die(
            '<h1>خطا!</h1>' .
            '<p>لطفاً کامنت خود را به زبان فارسی بنویسید.</p>' .
            '<p>کامنت شما باید حداقل ' . $min_persian_chars . ' کاراکتر فارسی داشته باشد.</p>',
            'کامنت غیرمجاز',
            array(
                'response' => 403,
                'back_link' => true
            )
        );
    }
    
    return $approved;
}
