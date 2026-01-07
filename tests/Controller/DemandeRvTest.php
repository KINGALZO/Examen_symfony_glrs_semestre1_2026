<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class DemandeRvTest extends WebTestCase
{
    public function testNewRequiresLogin()
    {
        $client = static::createClient();
        $client->request('GET', '/rv/new');
        $this->assertResponseRedirects();
    }
}
