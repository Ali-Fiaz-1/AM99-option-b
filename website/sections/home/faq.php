<?php defined("ROOT_PATH") or exit; /** @var array $FAQS */
$faq = [
    'title' => 'Answers to common questions',
    'items' => $FAQS,
    'label' => 'FAQs',
    'index' => '09 — Good to know',
    'bg'    => 'bg-paper-2',
    'more'  => true,
];
require ROOT_PATH . '/partials/faq.php';
