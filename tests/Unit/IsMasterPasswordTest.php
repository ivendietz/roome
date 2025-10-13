<?php

namespace Tests\Unit\Rules;

use App\Rules\IsMasterPassword;
use Tests\TestCase;

class IsMasterPasswordTest extends TestCase
{
    public const MASTER_PASSWORD = 'supersecret';

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.master_admin_password' => self::MASTER_PASSWORD]);
    }

    public function test_passes_with_correct_master_password()
    {
        $rule = new IsMasterPassword;

        $errorMessage = null;
        $rule->validate('password', self::MASTER_PASSWORD, function ($message) use (&$errorMessage) {
            $errorMessage = $message;
        });

        $this->assertNull($errorMessage);
    }

    public function test_fails_with_incorrect_master_password()
    {
        $rule = new IsMasterPassword;

        $errorMessage = null;
        $rule->validate('password', self::MASTER_PASSWORD.'adsdsads', function ($message) use (&$errorMessage) {
            $errorMessage = $message;
        });

        $this->assertNotNull($errorMessage);
        $this->assertStringContainsString(
            'Das eingegebene Passwort ist falsch',
            $errorMessage
        );
    }
}
