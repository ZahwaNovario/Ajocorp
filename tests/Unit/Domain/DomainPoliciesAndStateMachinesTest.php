<?php

namespace Tests\Unit\Domain;

use App\Domain\Enums\InquiryStatus;
use App\Domain\Enums\ProjectStatus;
use App\Domain\Exceptions\InvalidStatusTransitionException;
use App\Domain\Specifications\ProjectVisibilitySpecification;
use App\Domain\StateMachines\InquiryStatusTransition;
use PHPUnit\Framework\TestCase;

class DomainPoliciesAndStateMachinesTest extends TestCase
{
    public function test_project_visibility_specification_allows_only_public_statuses(): void
    {
        $spec = new ProjectVisibilitySpecification;

        $this->assertTrue($spec->isSatisfiedByStatus(ProjectStatus::Completed));
        $this->assertTrue($spec->isSatisfiedByStatus(ProjectStatus::InProgress));
        $this->assertTrue($spec->isSatisfiedByStatus(ProjectStatus::ComingSoon));
        $this->assertFalse($spec->isSatisfiedByStatus(ProjectStatus::Draft));
        $this->assertFalse($spec->isSatisfiedByStatus('archived'));
        $this->assertFalse($spec->isSatisfiedByStatus(null));
        $this->assertSame(['completed', 'in_progress', 'coming_soon'], $spec->allowedStatusValues());
    }

    public function test_inquiry_status_transition_enforces_directed_workflow_graph(): void
    {
        $machine = new InquiryStatusTransition;

        $this->assertTrue($machine->canTransition(InquiryStatus::New, InquiryStatus::Reviewed));
        $this->assertTrue($machine->canTransition(InquiryStatus::Reviewed, InquiryStatus::Contacted));
        $this->assertTrue($machine->canTransition(InquiryStatus::Contacted, InquiryStatus::Closed));
        $this->assertTrue($machine->canTransition(InquiryStatus::Closed, InquiryStatus::Reviewed));
        $this->assertTrue($machine->canTransition(InquiryStatus::Reviewed, InquiryStatus::Reviewed));

        $this->assertFalse($machine->canTransition(InquiryStatus::Closed, InquiryStatus::New));
        $this->assertFalse($machine->canTransition(InquiryStatus::Closed, InquiryStatus::Contacted));
    }

    public function test_inquiry_status_transition_throws_domain_exception_on_illegal_reopen_to_new(): void
    {
        $machine = new InquiryStatusTransition;

        $this->expectException(InvalidStatusTransitionException::class);
        $machine->assertCanTransition(InquiryStatus::Closed, InquiryStatus::New);
    }
}
