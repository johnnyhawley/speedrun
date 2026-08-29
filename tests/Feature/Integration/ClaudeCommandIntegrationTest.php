<?php

use Illuminate\Support\Facades\File;

use function Pest\Laravel\artisan;

describe('Claude Code Command Integration', function () {

    beforeEach(function () {
        $this->claudeCommandsPath = $this->app->basePath('.claude/commands');
        if (! File::exists($this->claudeCommandsPath)) {
            File::makeDirectory($this->claudeCommandsPath, 0755, true);
        }
    });

    it('publishes Claude commands correctly', function () {
        artisan('vendor:publish', [
            '--tag' => 'speedrun-claude',
            '--force' => true,
        ])->assertSuccessful();

        expect(File::exists($this->claudeCommandsPath.'/feature.md'))->toBeTrue();
    });

    it('feature command has correct frontmatter', function () {
        artisan('vendor:publish', [
            '--tag' => 'speedrun-claude',
            '--force' => true,
        ])->assertSuccessful();

        $content = File::get($this->claudeCommandsPath.'/feature.md');

        expect($content)->toContain('name: feature');
    });

});
