<?php

namespace App\CustomClasses;

class Report
{
    public static function fillReport($template, $data) {
        foreach ($data as $key => $value) {
            $template = preg_replace("/\{\{".$key."\}\}/", $value, $template);
        }
        return $template;
    }

    public static function clearNull($template) {
        $template = preg_replace("/\{\{.*?\}\}/", "", $template);
        return $template;
    }

    public static function fillDocxReport($template, $data) {
        foreach ($data as $key => $value) {
            $template->setValue($key, $value != null ? preg_replace('/\\\s/', '<w:t xml:space="preserve"> </w:t>', $value) : "");
        }
    }
}
