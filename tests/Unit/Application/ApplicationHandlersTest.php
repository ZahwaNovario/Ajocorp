<?php

namespace Tests\Unit\Application;

use App\Application\Contracts\InquiryRepository;
use App\Application\Contracts\ProjectRepository;
use App\Application\Contracts\ServiceRepository;
use App\Application\DTOs\SubmitInquiryData;
use App\Application\Handlers\ListProjectsHandler;
use App\Application\Handlers\ShowProjectHandler;
use App\Application\Handlers\SubmitInquiryHandler;
use App\Application\Commands\SubmitInquiryCommand;
use App\Application\Queries\ListProjectsQuery;
use App\Application\Queries\ShowProjectQuery;
use App\Domain\Contracts\SiteSettingReader;
use App\Domain\Specifications\ProjectVisibilitySpecification;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Response;
use Mockery;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ApplicationHandlersTest extends TestCase
{
    public function test_list_projects_handler_discards_malicious_service_slug_filter(): void
    {
        $settings = Mockery::mock(SiteSettingReader::class);
        $settings->shouldReceive('allMap')->once()->andReturn(['brand_name' => 'Ajocorp']);

        $services = Mockery::mock(ServiceRepository::class);
        $services->shouldReceive('activeOrdered')->once()->andReturn(new Collection);

        $projects = Mockery::mock(ProjectRepository::class);
        $projects->shouldReceive('publicCatalog')
            ->once()
            ->with(null)
            ->andReturn(new Collection);

        $handler = new ListProjectsHandler($settings, $services, $projects);
        $result = $handler->handle(new ListProjectsQuery(serviceSlug: '../../etc/passwd'));

        $this->assertNull($result['activeServiceSlug']);
    }

    public function test_show_project_handler_aborts_with_404_for_draft_project(): void
    {
        $settings = Mockery::mock(SiteSettingReader::class);
        $settings->shouldNotReceive('allMap');

        $projects = Mockery::mock(ProjectRepository::class);
        $projects->shouldNotReceive('loadDetailRelations');

        $draft = new Project;
        $draft->status = 'draft';

        $handler = new ShowProjectHandler($settings, $projects, new ProjectVisibilitySpecification);

        try {
            $handler->handle(new ShowProjectQuery($draft));
            $this->fail('Expected 404 HttpException was not thrown.');
        } catch (HttpException $exception) {
            $this->assertSame(Response::HTTP_NOT_FOUND, $exception->getStatusCode());
        }
    }

    public function test_submit_inquiry_handler_delegates_clean_dto_to_repository(): void
    {
        $dto = new SubmitInquiryData(
            name: 'Bima Pratama',
            email: 'bima@example.com',
            contactInfo: '081200001111',
            serviceId: 2,
            projectBrief: 'Build an internal warehouse inventory management platform.',
            budgetRange: '25-50 million IDR',
        );

        $expected = new Inquiry(['name' => 'Bima Pratama', 'status' => 'new']);

        $repo = Mockery::mock(InquiryRepository::class);
        $repo->shouldReceive('createNew')
            ->once()
            ->with([
                'name' => 'Bima Pratama',
                'email' => 'bima@example.com',
                'contact_info' => '081200001111',
                'service_id' => 2,
                'project_brief' => 'Build an internal warehouse inventory management platform.',
                'budget_range' => '25-50 million IDR',
            ])
            ->andReturn($expected);

        $handler = new SubmitInquiryHandler($repo);
        $actual = $handler->handle(new SubmitInquiryCommand($dto));

        $this->assertSame($expected, $actual);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
