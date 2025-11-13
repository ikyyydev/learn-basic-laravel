<?php

namespace Tests\Feature;


use Illuminate\Http\UploadedFile as HttpUploadedFile;
use Tests\TestCase;

class FileControllerTest extends TestCase
{
    public function testUpload() {
        $picture = HttpUploadedFile::fake()->image('rifki.jpg');

        $this->post('file/upload', [
            'picture' => $picture
        ])->assertSeeText('OKrifki.jpg');
    }
}
