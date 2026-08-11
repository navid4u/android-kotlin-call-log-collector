package com.callsync.app

import android.content.Context
import android.security.keystore.KeyGenParameterSpec
import android.security.keystore.KeyProperties
import android.util.Base64
import java.security.KeyStore
import javax.crypto.Cipher
import javax.crypto.KeyGenerator
import javax.crypto.SecretKey
import javax.crypto.spec.GCMParameterSpec

class SecureSettings(context: Context) {
    private val preferences = context.getSharedPreferences("settings", Context.MODE_PRIVATE)

    private fun key(): SecretKey {
        val keyStore = KeyStore.getInstance("AndroidKeyStore").apply { load(null) }
        return (keyStore.getKey(KEY_ALIAS, null) as? SecretKey)
            ?: KeyGenerator.getInstance(KeyProperties.KEY_ALGORITHM_AES, "AndroidKeyStore").run {
                init(
                    KeyGenParameterSpec.Builder(
                        KEY_ALIAS,
                        KeyProperties.PURPOSE_ENCRYPT or KeyProperties.PURPOSE_DECRYPT,
                    )
                        .setBlockModes(KeyProperties.BLOCK_MODE_GCM)
                        .setEncryptionPaddings(KeyProperties.ENCRYPTION_PADDING_NONE)
                        .build(),
                )
                generateKey()
            }
    }

    fun saveToken(value: String) {
        val cipher = Cipher.getInstance(TRANSFORMATION)
        cipher.init(Cipher.ENCRYPT_MODE, key())
        preferences.edit()
            .putString(TOKEN, Base64.encodeToString(cipher.doFinal(value.toByteArray()), Base64.NO_WRAP))
            .putString(IV, Base64.encodeToString(cipher.iv, Base64.NO_WRAP))
            .apply()
    }

    fun token(): String? = try {
        val encrypted = Base64.decode(preferences.getString(TOKEN, null), Base64.NO_WRAP)
        val iv = Base64.decode(preferences.getString(IV, null), Base64.NO_WRAP)
        val cipher = Cipher.getInstance(TRANSFORMATION)
        cipher.init(Cipher.DECRYPT_MODE, key(), GCMParameterSpec(128, iv))
        String(cipher.doFinal(encrypted))
    } catch (_: Exception) {
        null
    }

    var url: String
        get() = preferences.getString(URL, DEFAULT_URL) ?: DEFAULT_URL
        set(value) {
            preferences.edit().putString(URL, value.trimEnd('/')).apply()
        }

    var includeMissed: Boolean
        get() = preferences.getBoolean(MISSED, false)
        set(value) { preferences.edit().putBoolean(MISSED, value).apply() }

    var batchSize: Int
        get() = preferences.getInt(BATCH, 500).takeIf { it in setOf(250, 500, 1000) } ?: 500
        set(value) { preferences.edit().putInt(BATCH, value).apply() }

    var themeMode: String
        get() = preferences.getString(THEME, "system") ?: "system"
        set(value) { preferences.edit().putString(THEME, value).apply() }

    fun hasToken(): Boolean = token()?.isNotBlank() == true

    private companion object {
        const val KEY_ALIAS = "callsync"
        const val TRANSFORMATION = "AES/GCM/NoPadding"
        const val TOKEN = "token"
        const val IV = "iv"
        const val URL = "url"
        const val MISSED = "include_missed"
        const val BATCH = "batch_size"
        const val THEME = "theme_mode"
        const val DEFAULT_URL = "https://193.105.234.61"
    }
}
