<?php

namespace App\Http\Controllers;

/**
 * ToolsController
 */
class ToolsController extends Controller
{
    /**
     * Method index
     *
     * @return void
     */
    public function index()
    {
        return view('tools.index');
    }

    /**
     * Method htmlTools
     *
     * @return void
     */
    public function htmlTools()
    {
        return view('tools.html_tools');
    }

    /**
     * Method markdownToHtml
     *
     * @return void
     */
    public function markdownToHtml()
    {
        return view('tools.markdown_to_html');
    }

    /**
     * Method jsonFormatter
     *
     * @return void
     */
    public function jsonFormatter()
    {
        return view('tools.json_formatter');
    }

    /**
     * Method xmlToJson
     *
     * @return void
     */
    public function xmlToJson()
    {
        return view('tools.xml_to_json');
    }

    /**
     * Method csvToJson
     *
     * @return void
     */
    public function csvToJson()
    {
        return view('tools.csv_to_json');
    }

    /**
     * Method cssTools
     *
     * @return void
     */
    public function cssTools()
    {
        return view('tools.css_tools');
    }
}
