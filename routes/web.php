<?php

use App\Http\Controllers\MeetingController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\MeetingParticipantController;
use App\Http\Controllers\MeetingAgendaController;
use App\Http\Controllers\MeetingActionController;
use App\Http\Controllers\MeetingMinuteController;
use App\Http\Controllers\MeetingMinuteCommentController;
use App\Http\Controllers\MeetingAttachmentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginSubmit'])->name('login.submit');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logoutSubmit'])->name('logout.submit');

    Route::get('/organization', [OrganizationController::class, 'index'])->name('organization.index');
    Route::get('/organization/create', [OrganizationController::class, 'createOrganization'])->name('organization.create');
    Route::post('/organization/create', [OrganizationController::class, 'createSubmit'])->name('organization.create.submit');
    Route::get('/organization/details/{id}', [OrganizationController::class, 'organizationDetails'])->name('organization.details');
    Route::get('/organization/edit/{id}', [OrganizationController::class, 'edit'])->name('organization.edit');
    Route::post('/organization/edit/{id}', [OrganizationController::class, 'editSubmit'])->name('organization.edit.submit');

    Route::get('/meeting', [MeetingController::class, 'index'])->name('meeting.index');
    Route::get('/meeting/create', [MeetingController::class, 'createMeeting'])->name('meeting.create');
    Route::post('/meeting/create', [MeetingController::class, 'createSubmit'])->name('meeting.create.submit');
    Route::get('/meeting/details/{id}', [MeetingController::class, 'meetingDetails'])->name('meeting.details');
    Route::get('/meeting/{id}/export', [MeetingController::class, 'export'])->name('meeting.export');
    Route::get('/meeting/edit/{id}', [MeetingController::class, 'edit'])->name('meeting.edit');
    Route::post('/meeting/edit/{id}', [MeetingController::class, 'editSubmit'])->name('meeting.edit.submit');
    Route::post('/meeting/{id}/start', [MeetingController::class, 'startSubmit'])->name('meeting.start.submit');
    Route::post('/meeting/{id}/finish', [MeetingController::class, 'finishSubmit'])->name('meeting.finish.submit');
    Route::get('/meeting/{id}/attachments', [MeetingAttachmentController::class, 'index'])->name('meeting.attachment.index');
    Route::get('/meeting/{id}/attachments/create', [MeetingAttachmentController::class, 'create'])->name('meeting.attachment.create');
    Route::post('/meeting/{id}/attachments/create', [MeetingAttachmentController::class, 'createSubmit'])->name('meeting.attachment.create.submit');

    // Meeting participants
    Route::get('/meeting/{id}/participants', [MeetingParticipantController::class, 'index'])->name('meeting.participant.index');
    Route::get('/meeting/{id}/participants/create', [MeetingParticipantController::class, 'create'])->name('meeting.participant.create');
    Route::post('/meeting/{id}/participants/create', [MeetingParticipantController::class, 'createSubmit'])->name('meeting.participant.create.submit');
    Route::get('/meeting/{meetingId}/participants/{participantId}/edit', [MeetingParticipantController::class, 'edit'])->name('meeting.participant.edit');
    Route::post('/meeting/{meetingId}/participants/{participantId}/edit', [MeetingParticipantController::class, 'editSubmit'])->name('meeting.participant.edit.submit');
    Route::get('/meeting/{meetingId}/participants/{participantId}/attendance', [MeetingParticipantController::class, 'attendance'])->name('meeting.participant.attendance');
    Route::post('/meeting/{meetingId}/participants/{participantId}/attendance', [MeetingParticipantController::class, 'attendanceSubmit'])->name('meeting.participant.attendance.submit');
    Route::post('/meeting/{meetingId}/participants/{participantId}/delete', [MeetingParticipantController::class, 'destroySubmit'])->name('meeting.participant.destroy.submit');

    // Meeting agendas
    Route::get('/meeting/{id}/agendas', [MeetingAgendaController::class, 'index'])->name('meeting.agenda.index');
    Route::get('/meeting/{id}/agendas/create', [MeetingAgendaController::class, 'create'])->name('meeting.agenda.create');
    Route::post('/meeting/{id}/agendas/create', [MeetingAgendaController::class, 'createSubmit'])->name('meeting.agenda.create.submit');
    Route::get('/meeting/{meetingId}/agendas/{agendaId}/edit', [MeetingAgendaController::class, 'edit'])->name('meeting.agenda.edit');
    Route::post('/meeting/{meetingId}/agendas/{agendaId}/edit', [MeetingAgendaController::class, 'editSubmit'])->name('meeting.agenda.edit.submit');
    Route::post('/meeting/{meetingId}/agendas/{agendaId}/delete', [MeetingAgendaController::class, 'destroySubmit'])->name('meeting.agenda.destroy.submit');

    // Meeting minutes
    Route::get('/meeting/{id}/minutes', [MeetingMinuteController::class, 'index'])->name('meeting.minute.index');
    Route::get('/meeting/{id}/minutes/create', [MeetingMinuteController::class, 'create'])->name('meeting.minute.create');
    Route::post('/meeting/{id}/minutes/create', [MeetingMinuteController::class, 'createSubmit'])->name('meeting.minute.create.submit');
    Route::get('/meeting/{meetingId}/minutes/{minuteId}/edit', [MeetingMinuteController::class, 'edit'])->name('meeting.minute.edit');
    Route::post('/meeting/{meetingId}/minutes/{minuteId}/edit', [MeetingMinuteController::class, 'editSubmit'])->name('meeting.minute.edit.submit');
    Route::post('/meeting/{meetingId}/minutes/{minuteId}/delete', [MeetingMinuteController::class, 'destroySubmit'])->name('meeting.minute.destroy.submit');
    Route::get('/meeting/{meetingId}/minutes/{minuteId}/comments', [MeetingMinuteCommentController::class, 'index'])->name('meeting.minute.comment.index');
    Route::post('/meeting/{meetingId}/minutes/{minuteId}/comments/create', [MeetingMinuteCommentController::class, 'createSubmit'])->name('meeting.minute.comment.create.submit');

    // Meeting actions
    Route::get('/meeting/{id}/actions', [MeetingActionController::class, 'index'])->name('meeting.action.index');
    Route::get('/meeting/{id}/actions/create', [MeetingActionController::class, 'create'])->name('meeting.action.create');
    Route::post('/meeting/{id}/actions/create', [MeetingActionController::class, 'createSubmit'])->name('meeting.action.create.submit');
    Route::get('/meeting/{meetingId}/actions/{actionId}/edit', [MeetingActionController::class, 'edit'])->name('meeting.action.edit');
    Route::post('/meeting/{meetingId}/actions/{actionId}/edit', [MeetingActionController::class, 'editSubmit'])->name('meeting.action.edit.submit');
    Route::post('/meeting/{meetingId}/actions/{actionId}/delete', [MeetingActionController::class, 'destroySubmit'])->name('meeting.action.destroy.submit');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notification.index');
});
