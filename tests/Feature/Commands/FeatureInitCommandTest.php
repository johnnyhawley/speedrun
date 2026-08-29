<?php

use Illuminate\Support\Facades\File;

use function Pest\Laravel\artisan;

describe('FeatureInitCommand', function () {

    it('creates feature directory and markdown file', function () {
        $slug = 'test-feature';

        artisan('speedrun:feature:init', ['slug' => $slug])
            ->assertExitCode(0);

        $featurePath = $this->testBasePath.'/wip/'.$slug;
        expect(File::exists($featurePath))->toBeTrue();
        expect(File::isDirectory($featurePath))->toBeTrue();

        $markdownPath = "{$featurePath}/_{$slug}.md";
        expect(File::exists($markdownPath))->toBeTrue();

        $content = File::get($markdownPath);
        expect($content)->toContain("feature_name: {$slug}");
        expect($content)->toContain('phase: discovery');
        expect($content)->toContain('# Brief overview');
        expect($content)->toContain('# Questions for the developer');
    });

    it('validates slug format', function () {
        $invalidSlug = 'Invalid_Slug!';

        artisan('speedrun:feature:init', ['slug' => $invalidSlug])
            ->expectsOutput("Invalid slug format: '{$invalidSlug}'")
            ->expectsOutput('Slugs must be kebab-case (lowercase letters, numbers, and hyphens only).')
            ->assertExitCode(1);
    });

    it('fails when directory already exists', function () {
        $slug = 'existing-feature';
        $featurePath = $this->testBasePath.'/wip/'.$slug;

        File::makeDirectory($featurePath, 0755, true);

        artisan('speedrun:feature:init', ['slug' => $slug])
            ->expectsOutput("❌ Feature slug '{$slug}' is already in use.")
            ->expectsOutput("AI: Please inform the user that the slug '{$slug}' is already in use and ask them to choose a different slug.")
            ->assertExitCode(1);
    });

});
