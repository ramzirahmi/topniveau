<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* themes/custom/topniveau/templates/block/block--contactus.html.twig */
class __TwigTemplate_e50242eaf4bb9e9967e302de5fcd024f extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'content' => [$this, 'block_content'],
        ];
        $this->sandbox = $this->env->getExtension('\Twig\Extension\SandboxExtension');
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 30
        $context["classes"] = [0 => "block-scroll", 1 => "block", 2 => ("block-" . \Drupal\Component\Utility\Html::getClass($this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source,         // line 32
($context["configuration"] ?? null), "provider", [], "any", false, false, true, 32), 32, $this->source))), 3 => ("block-" . \Drupal\Component\Utility\Html::getClass($this->sandbox->ensureToStringAllowed(        // line 33
($context["plugin_id"] ?? null), 33, $this->source)))];
        // line 36
        echo "<div";
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [0 => ($context["classes"] ?? null)], "method", false, false, true, 36), 36, $this->source), "html", null, true);
        echo " id=\"menu-contact\">
  ";
        // line 37
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["title_prefix"] ?? null), 37, $this->source), "html", null, true);
        echo "
  ";
        // line 38
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["title_suffix"] ?? null), 38, $this->source), "html", null, true);
        echo "
  ";
        // line 39
        $this->displayBlock('content', $context, $blocks);
        // line 74
        echo "</div>
";
    }

    // line 39
    public function block_content($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 40
        echo "    <div class=\"container\">
      <div class=\"row\">
      <div class=\"col-12 text-center\">
      ";
        // line 43
        if (($context["label"] ?? null)) {
            // line 44
            echo "      <h2";
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["title_attributes"] ?? null), 44, $this->source), "html", null, true);
            echo ">";
            echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["label"] ?? null), 44, $this->source), "html", null, true);
            echo "</h2>
     ";
        }
        // line 46
        echo "     ";
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["content"] ?? null), "body", [], "any", false, false, true, 46), 46, $this->source), "html", null, true);
        echo "
     </div>
     </div>
      <div class=\"desktop-version d-none d-md-block\">
          <div class=\"row cards-contact-us\">
            ";
        // line 51
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["content"] ?? null), "field_contact_us", [], "any", false, false, true, 51), 51, $this->source), "html", null, true);
        echo "
          </div>
      </div>
      <div class=\"mobile-version d-block d-md-none cards-contact-us\">
                  <div class=\"swiper mySwiper-contact-us\">
                    <div class=\"swiper-wrapper\">
                    ";
        // line 57
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["content"] ?? null), "field_contact_us", [], "any", false, false, true, 57), 57, $this->source), "html", null, true);
        echo "
                    </div>
                    <div class=\"swiper-pagination\"></div>
                  </div>
      </div>
     <div class=\"webform\">
      <div class=\"row\">
      <div class=\"col-12 col-md-6\"> 
      ";
        // line 65
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["content"] ?? null), "field_contact", [], "any", false, false, true, 65), 65, $this->source), "html", null, true);
        echo "
      </div>
      <div class=\"col-12 col-md-6 content-map\">
          <iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3237.16376020281!2d10.81239578333752!3d35.77135350180176!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x130212b4795b5535%3A0x311098923d13f86e!2sCentre%20de%20formation%20Top%20Niveau!5e0!3m2!1sfr!2stn!4v1751022592986!5m2!1sfr!2stn\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>
      </div>
       </div>
       </div>
    </div>
  ";
    }

    public function getTemplateName()
    {
        return "themes/custom/topniveau/templates/block/block--contactus.html.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  112 => 65,  101 => 57,  92 => 51,  83 => 46,  75 => 44,  73 => 43,  68 => 40,  64 => 39,  59 => 74,  57 => 39,  53 => 38,  49 => 37,  44 => 36,  42 => 33,  41 => 32,  40 => 30,);
    }

    public function getSourceContext()
    {
        return new Source("{#
/**
 * @file
 * Theme override to display a block.
 *
 * Available variables:
 * - plugin_id: The ID of the block implementation.
 * - label: The configured label of the block if visible.
 * - configuration: A list of the block's configuration values.
 *   - label: The configured label for the block.
 *   - label_display: The display settings for the label.
 *   - provider: The module or other provider that provided this block plugin.
 *   - Block plugin specific settings will also be stored here.
 * - in_preview: Whether the plugin is being rendered in preview mode.
 * - content: The content of this block.
 * - attributes: array of HTML attributes populated by modules, intended to
 *   be added to the main container tag of this template.
 *   - id: A valid HTML ID and guaranteed unique.
 * - title_attributes: Same as attributes, except applied to the main title
 *   tag that appears in the template.
 * - title_prefix: Additional output populated by modules, intended to be
 *   displayed in front of the main title tag that appears in the template.
 * - title_suffix: Additional output populated by modules, intended to be
 *   displayed after the main title tag that appears in the template.
 *
 * @see template_preprocess_block()
 */
#}
{%
  set classes = ['block-scroll',
    'block',
    'block-' ~ configuration.provider|clean_class,
    'block-' ~ plugin_id|clean_class,
  ]
%}
<div{{ attributes.addClass(classes) }} id=\"menu-contact\">
  {{ title_prefix }}
  {{ title_suffix }}
  {% block content %}
    <div class=\"container\">
      <div class=\"row\">
      <div class=\"col-12 text-center\">
      {% if label %}
      <h2{{ title_attributes }}>{{ label }}</h2>
     {% endif %}
     {{content.body}}
     </div>
     </div>
      <div class=\"desktop-version d-none d-md-block\">
          <div class=\"row cards-contact-us\">
            {{content.field_contact_us}}
          </div>
      </div>
      <div class=\"mobile-version d-block d-md-none cards-contact-us\">
                  <div class=\"swiper mySwiper-contact-us\">
                    <div class=\"swiper-wrapper\">
                    {{content.field_contact_us}}
                    </div>
                    <div class=\"swiper-pagination\"></div>
                  </div>
      </div>
     <div class=\"webform\">
      <div class=\"row\">
      <div class=\"col-12 col-md-6\"> 
      {{content.field_contact}}
      </div>
      <div class=\"col-12 col-md-6 content-map\">
          <iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3237.16376020281!2d10.81239578333752!3d35.77135350180176!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x130212b4795b5535%3A0x311098923d13f86e!2sCentre%20de%20formation%20Top%20Niveau!5e0!3m2!1sfr!2stn!4v1751022592986!5m2!1sfr!2stn\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>
      </div>
       </div>
       </div>
    </div>
  {% endblock %}
</div>
", "themes/custom/topniveau/templates/block/block--contactus.html.twig", "C:\\laragon\\www\\topniveau\\web\\themes\\custom\\topniveau\\templates\\block\\block--contactus.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array("set" => 30, "block" => 39, "if" => 43);
        static $filters = array("clean_class" => 32, "escape" => 36);
        static $functions = array();

        try {
            $this->sandbox->checkSecurity(
                ['set', 'block', 'if'],
                ['clean_class', 'escape'],
                []
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}
