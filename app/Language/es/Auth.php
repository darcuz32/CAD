<?php

declare(strict_types=1);

/**
 * Textos de autenticación (Shield) en español.
 * Las claves coinciden con vendor/codeigniter4/shield/src/Language/en/Auth.php.
 */

return [
    // Excepciones
    'unknownAuthenticator'  => '{0} no es un autenticador válido.',
    'unknownUserProvider'   => 'No se pudo determinar el proveedor de usuarios.',
    'invalidUser'           => 'No se encontró el usuario indicado.',
    'bannedUser'            => 'No se puede iniciar sesión porque tu cuenta está bloqueada.',
    'logOutBannedUser'      => 'Se ha cerrado tu sesión porque tu cuenta está bloqueada.',
    'badAttempt'            => 'No se pudo iniciar sesión. Revisa tus credenciales.',
    'noPassword'            => 'No se puede validar un usuario sin contraseña.',
    'invalidPassword'       => 'No se pudo iniciar sesión. Revisa tu contraseña.',
    'noToken'               => 'Cada petición debe incluir un token de acceso en la cabecera {0}.',
    'badToken'              => 'El token de acceso no es válido.',
    'oldToken'              => 'El token de acceso ha caducado.',
    'noUserEntity'          => 'Se debe indicar la entidad de usuario para validar la contraseña.',
    'invalidEmail'          => 'No se pudo verificar que el correo "{0}" coincida con el registrado.',
    'unableSendEmailToUser' => 'Hubo un problema al enviar el correo. No se pudo enviar a "{0}".',
    'throttled'             => 'Se han hecho demasiadas peticiones desde esta dirección IP. Inténtalo de nuevo en {0} segundos.',
    'notEnoughPrivilege'    => 'No tienes el permiso necesario para realizar esta operación.',
    // Excepciones JWT
    'invalidJWT'     => 'El token no es válido.',
    'expiredJWT'     => 'El token ha caducado.',
    'beforeValidJWT' => 'El token todavía no está disponible.',

    'email'           => 'Correo electrónico',
    'username'        => 'Usuario',
    'password'        => 'Contraseña',
    'passwordConfirm' => 'Repite la contraseña',
    'haveAccount'     => '¿Ya tienes una cuenta?',
    'token'           => 'Token',

    // Botones
    'confirm' => 'Confirmar',
    'send'    => 'Enviar',

    // Registro
    'register'         => 'Registrarse',
    'registerDisabled' => 'El registro no está permitido actualmente.',
    'registerSuccess'  => '¡Bienvenido!',

    // Inicio de sesión
    'login'              => 'Iniciar sesión',
    'needAccount'        => '¿Necesitas una cuenta?',
    'rememberMe'         => 'Recordarme',
    'forgotPassword'     => '¿Olvidaste tu contraseña?',
    'useMagicLink'       => 'Usar un enlace de acceso',
    'magicLinkSubject'   => 'Tu enlace de acceso',
    'magicTokenNotFound' => 'No se pudo verificar el enlace.',
    'magicLinkExpired'   => 'Lo sentimos, el enlace ha caducado.',
    'checkYourEmail'     => '¡Revisa tu correo!',
    'magicLinkDetails'   => 'Te acabamos de enviar un correo con un enlace de acceso. Solo es válido durante {0} minutos.',
    'magicLinkDisabled'  => 'El uso de enlaces de acceso no está permitido actualmente.',
    'successLogout'      => 'Has cerrado sesión correctamente.',
    'backToLogin'        => 'Volver al inicio de sesión',

    // Contraseñas
    'errorPasswordLength'       => 'La contraseña debe tener al menos {0, number} caracteres.',
    'suggestPasswordLength'     => 'Las frases de paso (de hasta 255 caracteres) son más seguras y fáciles de recordar.',
    'errorPasswordCommon'       => 'La contraseña no debe ser una contraseña común.',
    'suggestPasswordCommon'     => 'La contraseña se comprobó contra más de 65 000 contraseñas comunes o filtradas en ataques.',
    'errorPasswordPersonal'     => 'La contraseña no puede contener datos personales.',
    'suggestPasswordPersonal'   => 'No uses variantes de tu correo o usuario como contraseña.',
    'errorPasswordTooSimilar'   => 'La contraseña es demasiado parecida al usuario.',
    'suggestPasswordTooSimilar' => 'No uses partes de tu usuario en la contraseña.',
    'errorPasswordPwned'        => 'La contraseña {0} ha quedado expuesta en una filtración de datos y ha aparecido {1, number} veces en {2} de contraseñas comprometidas.',
    'suggestPasswordPwned'      => '{0} nunca debe usarse como contraseña. Si la usas en algún sitio, cámbiala de inmediato.',
    'errorPasswordEmpty'        => 'Se requiere una contraseña.',
    'errorPasswordTooLongBytes' => 'La contraseña no puede superar {param} bytes.',
    'passwordChangeSuccess'     => 'Contraseña cambiada correctamente.',
    'userDoesNotExist'          => 'No se cambió la contraseña. El usuario no existe.',
    'resetTokenExpired'         => 'Lo sentimos. El token para restablecer la contraseña ha caducado.',

    // Datos comunes de los correos
    'emailInfo'      => 'Información sobre la persona:',
    'emailIpAddress' => 'Dirección IP:',
    'emailDevice'    => 'Dispositivo:',
    'emailDate'      => 'Fecha:',

    // Autenticación en dos pasos
    'email2FATitle'       => 'Autenticación en dos pasos',
    'confirmEmailAddress' => 'Confirma tu correo electrónico.',
    'emailEnterCode'      => 'Confirma tu correo',
    'emailConfirmCode'    => 'Introduce el código de 6 dígitos que acabamos de enviar a tu correo.',
    'email2FASubject'     => 'Tu código de autenticación',
    'email2FAMailBody'    => 'Tu código de autenticación es:',
    'invalid2FAToken'     => 'El código no es correcto.',
    'need2FA'             => 'Debes completar la verificación en dos pasos.',
    'needVerification'    => 'Revisa tu correo para completar la activación de la cuenta.',

    // Activación
    'emailActivateTitle'    => 'Activación por correo',
    'emailActivateBody'     => 'Te acabamos de enviar un correo con un código para confirmar tu dirección. Copia ese código y pégalo aquí abajo.',
    'emailActivateSubject'  => 'Tu código de activación',
    'emailActivateMailBody' => 'Usa el código siguiente para activar tu cuenta y empezar a usar el sitio.',
    'invalidActivateToken'  => 'El código no es correcto.',
    'needActivate'          => 'Debes completar tu registro confirmando el código enviado a tu correo.',
    'activationBlocked'     => 'Debes activar tu cuenta antes de iniciar sesión.',

    // Roles
    'unknownGroup' => '{0} no es un rol válido.',
    'missingTitle' => 'Los roles deben tener un título.',

    // Permisos
    'unknownPermission' => '{0} no es un permiso válido.',
];
