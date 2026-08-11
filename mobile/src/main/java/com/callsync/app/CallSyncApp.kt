package com.callsync.app
import android.app.Application
import androidx.room.Room
class CallSyncApp:Application(){lateinit var db:AppDatabase;override fun onCreate(){super.onCreate();db=Room.databaseBuilder(this,AppDatabase::class.java,"callsync.db").build()}}
