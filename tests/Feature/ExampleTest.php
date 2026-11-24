<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_redirects_to_the_default_locale(): void
    {
        $this->get('/')->assertRedirect('/ar');
    }

    public function test_paths_without_a_locale_are_redirected(): void
    {
        $this->get('/terms')->assertRedirect('/ar/terms');
    }

    public function test_the_home_page_renders_in_both_locales(): void
    {
        $this->get('/ar')->assertOk()->assertSee('منصة النشاط الطلابي');
        $this->get('/en')->assertOk()->assertSee('Student Activities Platform');
    }

    public function test_admin_pages_require_a_session(): void
    {
        $this->get('/ar/admin/dashboard')->assertRedirect('/ar/login');
        $this->getJson('/api/admin/users')->assertStatus(401);
    }
}
