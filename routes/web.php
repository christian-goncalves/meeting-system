<?php

use App\Http\Controllers\MeetingController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\MeetingParticipantController;
use App\Http\Controllers\MeetingAgendaController;
use App\Http\Controllers\MeetingActionController;
use App\Http\Controllers\MeetingMinuteController;
use Illuminate\Support\Facades\Route;

// Route::middleware(['auth'])->group(function () {
    Route::get('/organization', [OrganizationController::class, 'index'])->name('organization.index');
    Route::get('/organization/create', [OrganizationController::class, 'createOrganization'])->name('organization.create');
    Route::post('/organization/create', [OrganizationController::class, 'createSubmit'])->name('organization.create.submit');
    Route::get('/organization/details/{id}', [OrganizationController::class, 'organizationDetails'])->name('organization.details');

    Route::get('/meeting', [MeetingController::class, 'index'])->name('meeting.index');
    Route::get('/meeting/create', [MeetingController::class, 'createMeeting'])->name('meeting.create');
    Route::post('/meeting/create', [MeetingController::class, 'createSubmit'])->name('meeting.create.submit');
    Route::get('/meeting/details/{id}', [MeetingController::class, 'meetingDetails'])->name('meeting.details');

    // Meeting participants
    Route::get('/meeting/{id}/participants', [MeetingParticipantController::class, 'index'])->name('meeting.participant.index');
    Route::get('/meeting/{id}/participants/create', [MeetingParticipantController::class, 'create'])->name('meeting.participant.create');
    Route::post('/meeting/{id}/participants/create', [MeetingParticipantController::class, 'createSubmit'])->name('meeting.participant.create.submit');
    Route::post('/meeting/{meetingId}/participants/{participantId}/delete', [MeetingParticipantController::class, 'destroySubmit'])->name('meeting.participant.destroy.submit');

    // Meeting agendas
    Route::get('/meeting/{id}/agendas', [MeetingAgendaController::class, 'index'])->name('meeting.agenda.index');
    Route::get('/meeting/{id}/agendas/create', [MeetingAgendaController::class, 'create'])->name('meeting.agenda.create');
    Route::post('/meeting/{id}/agendas/create', [MeetingAgendaController::class, 'createSubmit'])->name('meeting.agenda.create.submit');
    Route::post('/meeting/{meetingId}/agendas/{agendaId}/delete', [MeetingAgendaController::class, 'destroySubmit'])->name('meeting.agenda.destroy.submit');

    // Meeting minutes
    Route::get('/meeting/{id}/minutes', [MeetingMinuteController::class, 'index'])->name('meeting.minute.index');
    Route::get('/meeting/{id}/minutes/create', [MeetingMinuteController::class, 'create'])->name('meeting.minute.create');
    Route::post('/meeting/{id}/minutes/create', [MeetingMinuteController::class, 'createSubmit'])->name('meeting.minute.create.submit');
    Route::post('/meeting/{meetingId}/minutes/{minuteId}/delete', [MeetingMinuteController::class, 'destroySubmit'])->name('meeting.minute.destroy.submit');

    // Meeting actions
    Route::get('/meeting/{id}/actions', [MeetingActionController::class, 'index'])->name('meeting.action.index');
    Route::get('/meeting/{id}/actions/create', [MeetingActionController::class, 'create'])->name('meeting.action.create');
    Route::post('/meeting/{id}/actions/create', [MeetingActionController::class, 'createSubmit'])->name('meeting.action.create.submit');
    Route::post('/meeting/{meetingId}/actions/{actionId}/delete', [MeetingActionController::class, 'destroySubmit'])->name('meeting.action.destroy.submit');
// });
