<?php

class PreferenceController
{
    public function show()
    {
        $user = currentUser();
        $prefs = UserPreference::get($user['id']);
        Flight::render('profile/preferences', ['prefs' => $prefs, 'success' => null]);
    }

    public function update()
    {
        $user = currentUser();

        $language = $_POST['language'] ?? 'fr';
        if (!in_array($language, ['fr', 'en'])) {
            $language = 'fr';
        }

        $notifications = isset($_POST['notifications']) ? 1 : 0;

        UserPreference::update($user['id'], $language, $notifications);

        setFlash('Preferences mises a jour.');
        Flight::redirect('/profile/preferences');
    }
}