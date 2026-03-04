<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* pessoas_report.html */
class __TwigTemplate_8c22328ccc2dae1556edd1385793b4d5 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<table class=\"table table-bordered\" width=\"100%\">
  <tr bgcolor=\"#7A9BCB\" style=\"color:white\">
      <td colspan=\"8\"><b>Pessoas</b></td>
  </tr>
    <tr bgcolor=\"#C0C3E8\">
        <td>Id</td>
        <td>Nome</td>
        <td>Telefone</td>
        <td>Email</td>
        <td>Total</td>
        <td>Aberto</td>
    </tr>
  ";
        // line 13
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["pessoas"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["pessoa"]) {
            // line 14
            yield "  <tr>
      <td align=\"center\"> ";
            // line 15
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["pessoa"], "id", [], "any", false, false, false, 15), "html", null, true);
            yield " </td>
      <td> ";
            // line 16
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["pessoa"], "nome", [], "any", false, false, false, 16), "html", null, true);
            yield " </td>
      <td align=\"center\"> ";
            // line 17
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["pessoa"], "telefone", [], "any", false, false, false, 17), "html", null, true);
            yield " </td>
      <td align=\"center\"> ";
            // line 18
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["pessoa"], "email", [], "any", false, false, false, 18), "html", null, true);
            yield " </td>
      <td align=\"right\"> R\$ ";
            // line 19
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["pessoa"], "total", [], "any", false, false, false, 19), 2, ",", "."), "html", null, true);
            yield " </td>
      <td align=\"right\"> R\$ ";
            // line 20
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["pessoa"], "aberto", [], "any", false, false, false, 20), 2, ",", "."), "html", null, true);
            yield " </td>
  </tr>
  ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['pessoa'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 23
        yield "</table>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "pessoas_report.html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  92 => 23,  83 => 20,  79 => 19,  75 => 18,  71 => 17,  67 => 16,  63 => 15,  60 => 14,  56 => 13,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "pessoas_report.html", "C:\\xampp\\htdocs\\JFast\\App\\Resources\\pessoas_report.html");
    }
}
