<?php

use PHPUnit\Framework\TestCase;

class TestableController extends BaseController
{
    public function checkPositiveId(array $source, string $key = 'id'): ?int
    {
        return $this->extractPositiveId($source, $key);
    }

    public function validateSample(array $data): array
    {
        $errors = [];
        $this->requireText($data, 'name', 'El nombre', 50, $errors);
        $this->requireIntRange($data, 'days', 'Los días', 1, 7, $errors);
        $this->requireNonNegativeDecimal($data, 'price', 'El precio', $errors);
        $this->requireInList($data, 'status', 'El estado', ['active', 'inactive'], $errors);
        return $errors;
    }
}

class ValidationAndHelperTest extends TestCase
{
    protected function tearDown(): void
    {
        unset($_GET['partial'], $_POST['partial'], $_SERVER['HTTP_X_CLIENT_NODE']);
    }

    public function testEscapePreventsXss(): void
    {
        $raw = '<script>alert("xss")</script>';
        $escaped = AppHelper::escape($raw);
        $this->assertSame('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', $escaped);
    }

    public function testPartialRequestDetection(): void
    {
        $this->assertFalse(AppHelper::isPartialRequest());

        $_GET['partial'] = '1';
        $this->assertTrue(AppHelper::isPartialRequest());
        $this->assertStringContainsString('partial=1', AppHelper::routeUrl('service', 'index'));

        unset($_GET['partial']);
        $_SERVER['HTTP_X_CLIENT_NODE'] = '1';
        $this->assertTrue(AppHelper::isPartialRequest());
    }

    public function testExtractPositiveIdRejectsInvalidValues(): void
    {
        $ctrl = new TestableController();
        $this->assertNull($ctrl->checkPositiveId([]));
        $this->assertNull($ctrl->checkPositiveId(['id' => '0']));
        $this->assertNull($ctrl->checkPositiveId(['id' => '-5']));
        $this->assertNull($ctrl->checkPositiveId(['id' => 'abc']));
        $this->assertSame(12, $ctrl->checkPositiveId(['id' => '12']));
    }

    public function testBaseValidationRules(): void
    {
        $ctrl = new TestableController();

        $invalid = $ctrl->validateSample([
            'name' => '   ',
            'days' => '9',
            'price' => '-10',
            'status' => 'unknown',
        ]);
        $this->assertArrayHasKey('name', $invalid);
        $this->assertArrayHasKey('days', $invalid);
        $this->assertArrayHasKey('price', $invalid);
        $this->assertArrayHasKey('status', $invalid);

        $valid = $ctrl->validateSample([
            'name' => 'Entrenamiento Personal',
            'days' => '4',
            'price' => '35.50',
            'status' => 'active',
        ]);
        $this->assertEmpty($valid);
    }
}
