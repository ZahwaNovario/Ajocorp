<div class="ajo-rail-top">
    <div class="ajo-tseg" role="group" aria-label="Theme" x-data x-on:click.stop>
        <button type="button" aria-label="Light theme" x-bind:class="{ on: !document.documentElement.classList.contains('dark') }" x-on:click="ajoTheme('light')"><x-filament::icon icon="heroicon-o-sun" class="h-[18px] w-[18px]" /></button>
        <button type="button" aria-label="Dark theme" x-bind:class="{ on: document.documentElement.classList.contains('dark') }" x-on:click="ajoTheme('dark')"><x-filament::icon icon="heroicon-o-moon" class="h-[18px] w-[18px]" /></button>
    </div>
    <span class="ajo-rail-div" aria-hidden="true"></span>
</div>
