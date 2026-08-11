package com.callsync.app
import android.Manifest
import android.content.pm.PackageManager
import android.os.Bundle
import android.provider.CallLog
import androidx.activity.ComponentActivity
import androidx.activity.compose.*
import androidx.activity.result.contract.ActivityResultContracts
import androidx.compose.foundation.layout.*
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Modifier
import androidx.compose.ui.platform.LocalLayoutDirection
import androidx.compose.ui.unit.*
import androidx.core.content.ContextCompat
import androidx.lifecycle.lifecycleScope
import kotlinx.coroutines.*
import okhttp3.*
import okhttp3.MediaType.Companion.toMediaType
import okhttp3.RequestBody.Companion.toRequestBody
import org.json.*
import java.util.concurrent.TimeUnit
class MainActivity:ComponentActivity(){
 private val dao get()=(application as CallSyncApp).db.dao();private lateinit var settings:SecureSettings
 override fun onCreate(b:Bundle?){super.onCreate(b);settings=SecureSettings(this);setContent{MaterialTheme{CompositionLocalProvider(LocalLayoutDirection provides LayoutDirection.Rtl){Screen()}}}}
 @Composable private fun Screen(){var status by remember{mutableStateOf("")};var total by remember{mutableIntStateOf(0)};var pending by remember{mutableIntStateOf(0)};var privacy by remember{mutableStateOf(false)};val launcher=rememberLauncherForActivityResult(ActivityResultContracts.RequestPermission()){if(it)runSync{status=it}}
  LaunchedEffect(status){withContext(Dispatchers.IO){total=dao.total();pending=dao.pendingCount()}}
  Scaffold(bottomBar={NavigationBar{NavigationBarItem(selected=true,onClick={},icon={Text("⌂")},label={Text("خانه")});NavigationBarItem(selected=false,onClick={},icon={Text("▣")},label={Text("دیتابیس")});NavigationBarItem(selected=false,onClick={},icon={Text("⚙")},label={Text("تنظیمات")})}}){pad->Column(Modifier.padding(pad).padding(24.dp).fillMaxSize(),verticalArrangement=Arrangement.spacedBy(16.dp)){Text("CallSync",style=MaterialTheme.typography.headlineLarge);Card{Column(Modifier.padding(20.dp)){Text("بازه زمانی");Text("۲۴ ساعت اخیر");Text("کل شماره‌ها: \${total}");Text("در انتظار ارسال: \${pending}")}};Button(onClick={if(ContextCompat.checkSelfPermission(this@MainActivity,Manifest.permission.READ_CALL_LOG)==PackageManager.PERMISSION_GRANTED)runSync{status=it}else privacy=true},modifier=Modifier.fillMaxWidth()){Text("دریافت و بروزرسانی")};if(status.startsWith("در حال"))LinearProgressIndicator(Modifier.fillMaxWidth());Text(status);ServerSettings()}}
  if(privacy)AlertDialog(onDismissRequest={privacy=false},title={Text("دسترسی گزارش تماس")},text={Text("این برنامه برای استخراج شماره‌های موبایل از گزارش تماس در بازه زمانی انتخابی نیاز به دسترسی دارد. نام مخاطب، مدت تماس و سایر اطلاعات تماس ذخیره یا ارسال نمی‌شود.")},confirmButton={TextButton(onClick={privacy=false;launcher.launch(Manifest.permission.READ_CALL_LOG)}){Text("ادامه")}},dismissButton={TextButton(onClick={privacy=false}){Text("انصراف")}})
 }
 @Composable private fun ServerSettings(){var u by remember{mutableStateOf(settings.url)};var t by remember{mutableStateOf("")};OutlinedTextField(u,{u=it},label={Text("آدرس HTTPS سرور")},modifier=Modifier.fillMaxWidth());OutlinedTextField(t,{t=it},label={Text("API Token")},modifier=Modifier.fillMaxWidth());Button(onClick={settings.url=u;if(t.isNotBlank())settings.saveToken(t)}){Text("ذخیره تنظیمات")};Text("نسخه ۱.۰.۰")}
 private fun runSync(show:(String)->Unit){lifecycleScope.launch{try{show("در حال بررسی گزارش تماس…");val set=withContext(Dispatchers.IO){scan()};show("در حال ذخیره شماره‌های جدید…");withContext(Dispatchers.IO){dao.insert(set.map(::LocalNumber));uploadAll(show)};show("همگام‌سازی کامل شد")}catch(e:Exception){show(e.message?:"خطا")}}}
 private fun scan():Set<String>{val now=System.currentTimeMillis();val out=HashSet<String>();contentResolver.query(CallLog.Calls.CONTENT_URI,arrayOf(CallLog.Calls.NUMBER),"DATE>=? AND DATE<=? AND TYPE IN (?,?)",arrayOf((now-86400000).toString(),now.toString(),CallLog.Calls.INCOMING_TYPE.toString(),CallLog.Calls.OUTGOING_TYPE.toString()),null)?.use{while(it.moveToNext())PhoneNormalizer.normalize(it.getString(0))?.let(out::add)};return out}
 private fun uploadAll(show:(String)->Unit){val client=OkHttpClient.Builder().connectTimeout(10,TimeUnit.SECONDS).readTimeout(30,TimeUnit.SECONDS).build();var n=0;while(true){val phones=runBlocking{dao.pending(500)};if(phones.isEmpty())return;show("در حال ارسال — بسته \${++n}");val body=JSONObject().put("numbers",JSONArray(phones)).toString().toRequestBody("application/json".toMediaType());val req=Request.Builder().url(settings.url+"/api/v1/numbers/import").header("Authorization","Bearer "+(settings.token()?:error("توکن تنظیم نشده است"))).post(body).build();client.newCall(req).execute().use{if(!it.isSuccessful)error("خطای سرور: \${it.code}")};phones.chunked(350).forEach{runBlocking{dao.synced(it)}}}}
}
