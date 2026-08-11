package com.callsync.app
import android.content.Context
import android.security.keystore.*
import android.util.Base64
import java.security.KeyStore
import javax.crypto.*
import javax.crypto.spec.GCMParameterSpec
class SecureSettings(c:Context){private val p=c.getSharedPreferences("settings",0);private fun key():SecretKey{val k=KeyStore.getInstance("AndroidKeyStore").apply{load(null)};return(k.getKey("callsync",null)as?SecretKey)?:KeyGenerator.getInstance("AES","AndroidKeyStore").run{init(KeyGenParameterSpec.Builder("callsync",3).setBlockModes("GCM").setEncryptionPaddings("NoPadding").build());generateKey()}};fun saveToken(v:String){val x=Cipher.getInstance("AES/GCM/NoPadding");x.init(Cipher.ENCRYPT_MODE,key());p.edit().putString("t",Base64.encodeToString(x.doFinal(v.toByteArray()),2)).putString("iv",Base64.encodeToString(x.iv,2)).apply()};fun token():String?=try{val x=Cipher.getInstance("AES/GCM/NoPadding");x.init(Cipher.DECRYPT_MODE,key(),GCMParameterSpec(128,Base64.decode(p.getString("iv",""),2)));String(x.doFinal(Base64.decode(p.getString("t",""),2)))}catch(e:Exception){null};var url:String get()=p.getString("url","https://193.105.234.61")!! set(v){p.edit().putString("url",v.trimEnd('/')).apply()}}
