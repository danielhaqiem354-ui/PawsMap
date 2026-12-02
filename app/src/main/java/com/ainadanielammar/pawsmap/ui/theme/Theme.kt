package com.ainadanielammar.pawsmap.ui.theme

import androidx.compose.foundation.isSystemInDarkTheme
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.darkColorScheme
import androidx.compose.material3.lightColorScheme
import androidx.compose.runtime.Composable
import androidx.compose.ui.graphics.Color

private val DarkColorScheme = darkColorScheme(
    primary = SageGreen,
    onPrimary = DeepForest,
    primaryContainer = DeepForest,
    onPrimaryContainer = SageGreen,

    secondary = WarmOrange,
    onSecondary = NightForest,
    secondaryContainer = Color(0xFF4D3319),
    onSecondaryContainer = LightOrange,

    tertiary = RescueRed,
    onTertiary = Color.White,
    tertiaryContainer = Color(0xFF531E1E),
    onTertiaryContainer = RescueRedContainer,

    background = NightForest,
    onBackground = NightCream,

    surface = SurfaceDark,
    onSurface = NightCream,
    surfaceVariant = SurfaceVariantDark,
    onSurfaceVariant = OnSurfaceVariantDark,
    outline = OutlineDark
)

private val LightColorScheme = lightColorScheme(
    primary = ForestGreen,
    onPrimary = Color.White,
    primaryContainer = ForestGreenContainer,
    onPrimaryContainer = OnForestGreenContainer,

    secondary = WarmOrange,
    onSecondary = Color.White,
    secondaryContainer = WarmOrangeContainer,
    onSecondaryContainer = OnWarmOrangeContainer,

    tertiary = RescueRed,
    onTertiary = Color.White,
    tertiaryContainer = RescueRedContainer,
    onTertiaryContainer = OnRescueRedContainer,

    background = Cream,
    onBackground = DeepForest,

    surface = SurfaceLight,
    onSurface = DeepForest,
    surfaceVariant = SurfaceVariantLight,
    onSurfaceVariant = OnSurfaceVariantLight,
    outline = OutlineLight
)

@Composable
fun PawsMapTheme(
    darkTheme: Boolean = isSystemInDarkTheme(),
    content: @Composable () -> Unit
) {
    val colorScheme = if (darkTheme) DarkColorScheme else LightColorScheme

    MaterialTheme(
        colorScheme = colorScheme,
        typography = Typography,
        content = content
    )
}
