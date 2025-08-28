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

/* themes/custom/topniveau/templates/block/block--about.html.twig */
class __TwigTemplate_a49ab1b0f36133d0a8b0063a27d3d5b0 extends Template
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
        echo " id=\"menu-a-propos\">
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
        // line 70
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
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["content"] ?? null), "field_sous_titre", [], "any", false, false, true, 46), 46, $this->source), "html", null, true);
        echo "
     </div>
     </div>
     <div class=\"row\">
     <div class=\"col-12 col-md-6\">";
        // line 50
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["content"] ?? null), "body", [], "any", false, false, true, 50), 50, $this->source), "html", null, true);
        echo "</div>
     <div class=\"col-12 col-md-6\">";
        // line 51
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["content"] ?? null), "field_image", [], "any", false, false, true, 51), 51, $this->source), "html", null, true);
        echo "</div>
     </div>
     <div class=\"about-cards\">
          <div class=\"desktop-version d-none d-md-block\">
            <div class=\"row\">
            ";
        // line 56
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["content"] ?? null), "field_about_us", [], "any", false, false, true, 56), 56, $this->source), "html", null, true);
        echo "
            </div>
          </div>
           <div class=\"mobile-version d-block d-md-none\">
                  <div class=\"swiper mySwiper-about-us\">
                    <div class=\"swiper-wrapper\">
                    ";
        // line 62
        echo $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(twig_get_attribute($this->env, $this->source, ($context["content"] ?? null), "field_about_us", [], "any", false, false, true, 62), 62, $this->source), "html", null, true);
        echo "
                    </div>
                    <div class=\"swiper-pagination\"></div>
                  </div>
           </div>
       </div>
    </div>
  ";
    }

    public function getTemplateName()
    {
        return "themes/custom/topniveau/templates/block/block--about.html.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  112 => 62,  103 => 56,  95 => 51,  91 => 50,  83 => 46,  75 => 44,  73 => 43,  68 => 40,  64 => 39,  59 => 70,  57 => 39,  53 => 38,  49 => 37,  44 => 36,  42 => 33,  41 => 32,  40 => 30,);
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
<div{{ attributes.addClass(classes) }} id=\"menu-a-propos\">
  {{ title_prefix }}
  {{ title_suffix }}
  {% block content %}
    <div class=\"container\">
      <div class=\"row\">
      <div class=\"col-12 text-center\">
      {% if label %}
      <h2{{ title_attributes }}>{{ label }}</h2>
     {% endif %}
     {{content.field_sous_titre}}
     </div>
     </div>
     <div class=\"row\">
     <div class=\"col-12 col-md-6\">{{content.body}}</div>
     <div class=\"col-12 col-md-6\">{{content.field_image}}</div>
     </div>
     <div class=\"about-cards\">
          <div class=\"desktop-version d-none d-md-block\">
            <div class=\"row\">
            {{content.field_about_us}}
            </div>
          </div>
           <div class=\"mobile-version d-block d-md-none\">
                  <div class=\"swiper mySwiper-about-us\">
                    <div class=\"swiper-wrapper\">
                    {{content.field_about_us}}
                    </div>
                    <div class=\"swiper-pagination\"></div>
                  </div>
           </div>
       </div>
    </div>
  {% endblock %}
</div>
", "themes/custom/topniveau/templates/block/block--about.html.twig", "C:\\laragon\\www\\topniveau\\web\\themes\\custom\\topniveau\\templates\\block\\block--about.html.twig");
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
