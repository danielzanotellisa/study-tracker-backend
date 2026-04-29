<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use OpenApi\Attributes as OA;

#[OA\Info(title: 'Study Tracker API', version: '1.0.0')]
#[OA\Server(url: '/api', description: 'Study Tracker API server')]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT',
)]
final class OpenApiSpec
{
    #[OA\Post(path: '/auth/register', tags: ['Auth'], responses: [new OA\Response(response: 201, description: 'Registered')])]
    public function authRegister(): void {}

    #[OA\Post(path: '/auth/login', tags: ['Auth'], responses: [new OA\Response(response: 200, description: 'Login')])]
    public function authLogin(): void {}

    #[OA\Post(path: '/auth/refresh', tags: ['Auth'], security: [['bearerAuth' => []]], responses: [new OA\Response(response: 200, description: 'Refreshed')])]
    public function authRefresh(): void {}

    #[OA\Post(path: '/auth/logout', tags: ['Auth'], security: [['bearerAuth' => []]], responses: [new OA\Response(response: 200, description: 'Logged out')])]
    public function authLogout(): void {}

    #[OA\Get(path: '/subjects', tags: ['Subjects'], security: [['bearerAuth' => []]], responses: [new OA\Response(response: 200, description: 'List subjects')])]
    public function subjectsIndex(): void {}

    #[OA\Post(path: '/subjects', tags: ['Subjects'], security: [['bearerAuth' => []]], responses: [new OA\Response(response: 201, description: 'Create subject')])]
    public function subjectsStore(): void {}

    #[OA\Get(path: '/subjects/{subject}', tags: ['Subjects'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'subject', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'Show subject')])]
    public function subjectsShow(): void {}

    #[OA\Put(path: '/subjects/{subject}', tags: ['Subjects'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'subject', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'Update subject')])]
    public function subjectsUpdate(): void {}

    #[OA\Delete(path: '/subjects/{subject}', tags: ['Subjects'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'subject', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 204, description: 'Delete subject')])]
    public function subjectsDestroy(): void {}

    #[OA\Get(path: '/study-sessions', tags: ['Study Sessions'], security: [['bearerAuth' => []]], responses: [new OA\Response(response: 200, description: 'List study sessions')])]
    public function sessionsIndex(): void {}

    #[OA\Post(path: '/study-sessions', tags: ['Study Sessions'], security: [['bearerAuth' => []]], responses: [new OA\Response(response: 201, description: 'Create study session')])]
    public function sessionsStore(): void {}

    #[OA\Get(path: '/study-sessions/{study_session}', tags: ['Study Sessions'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'study_session', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'Show study session')])]
    public function sessionsShow(): void {}

    #[OA\Put(path: '/study-sessions/{study_session}', tags: ['Study Sessions'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'study_session', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'Update study session')])]
    public function sessionsUpdate(): void {}

    #[OA\Delete(path: '/study-sessions/{study_session}', tags: ['Study Sessions'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'study_session', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 204, description: 'Delete study session')])]
    public function sessionsDestroy(): void {}

    #[OA\Get(path: '/goals', tags: ['Goals'], security: [['bearerAuth' => []]], responses: [new OA\Response(response: 200, description: 'List goals')])]
    public function goalsIndex(): void {}

    #[OA\Post(path: '/goals', tags: ['Goals'], security: [['bearerAuth' => []]], responses: [new OA\Response(response: 201, description: 'Create goal')])]
    public function goalsStore(): void {}

    #[OA\Get(path: '/goals/{goal}', tags: ['Goals'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'goal', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'Show goal')])]
    public function goalsShow(): void {}

    #[OA\Put(path: '/goals/{goal}', tags: ['Goals'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'goal', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'Update goal')])]
    public function goalsUpdate(): void {}

    #[OA\Delete(path: '/goals/{goal}', tags: ['Goals'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'goal', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 204, description: 'Delete goal')])]
    public function goalsDestroy(): void {}

    #[OA\Get(path: '/stats', tags: ['Stats'], security: [['bearerAuth' => []]], responses: [new OA\Response(response: 200, description: 'Global stats')])]
    public function statsGlobal(): void {}

    #[OA\Get(path: '/stats/subject/{id}', tags: ['Stats'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'Subject stats')])]
    public function statsSubject(): void {}
}
