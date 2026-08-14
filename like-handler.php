<?php

// Проверка авторизации
if (!$modx->user->hasSessionContext('web')) {
    return json_encode([
        'success' => false, 
        'message' => 'Лайкать могут только авторизованные пользователи'
    ]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    return json_encode(['success' => false, 'message' => "Некорректный способ отправки запроса"]);
}


$postId = isset($_POST['id'])     ? (int) $_POST['id'] : 0;
$action = isset($_POST['action']) ? $_POST['action']   : '';

if (!$postId || $action !== 'like') {
    return json_encode(['success' => false, 'message' => "Неизвестное действие или id объекта"]);
}


$resource = $modx->getObject('modResource', $postId);

if (!$resource) {
    return json_encode(['success' => false, 'message' => "Ресурс не найден"]);
}


$userId = $modx->user->get('id');

if (!$userId) {
    return json_encode(['success' => false, 'message' => "Ошибка определения пользователя"]);
}


$tvName       = 'like';
$tvUsersName  = 'liked_users';

$currentLikes = (int) $resource->getTVValue($tvName);

$usersTvValue = $resource->getTVValue($tvUsersName);
$likedUsers   = !empty($usersTvValue) 
                    ? 
                        array_map('intval', array_filter(explode(',', $usersTvValue))) 
                    : 
                        [];


if (in_array($userId, $likedUsers)) {
    $newLikes = $currentLikes - 1;
    if ($newLikes < 0) $newLikes = 0;
    
    $likedUsers = array_diff($likedUsers, [$userId]);
    $userAction = 'unliked';
} else {
    $newLikes     = $currentLikes + 1;
    
    $likedUsers[] = $userId;
    $userAction   = 'liked';
}


$likedUsers      = array_values(array_unique($likedUsers));
$newUsersTvValue = implode(',', $likedUsers);


$resource->setTVValue($tvName, $newLikes);
$resource->setTVValue($tvUsersName, $newUsersTvValue);



return json_encode([
    'success'     => true,
    'new_count'   => $newLikes,
    'user_action' => $userAction,
    'message'     => "Лайк обработан"
]);