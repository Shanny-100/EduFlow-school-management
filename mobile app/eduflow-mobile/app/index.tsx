import { useRouter } from 'expo-router';
import { useState } from 'react';
import { Image, KeyboardAvoidingView, Platform, Pressable, ScrollView, StyleSheet, Text, TextInput, View } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';

import { findUserByEmail } from '../src/lib/database';
import { roles, type Role } from '../src/types';

export default function LoginScreen() {
  const router = useRouter();
  const [email, setEmail] = useState('admin@eduflow.edu');
  const [password, setPassword] = useState('');
  const [selectedRole, setSelectedRole] = useState<Role>('Administrator');
  const [showPassword, setShowPassword] = useState(false);
  const [error, setError] = useState('');

  const handleLogin = () => {
    const trimmedEmail = email.trim();

    if (!trimmedEmail || !password.trim()) {
      setError('Please enter both your email and password.');
      return;
    }

    const user = findUserByEmail(trimmedEmail);

    if (!user) {
      setError('We could not find an account for that email address.');
      return;
    }

    if (user.role !== selectedRole) {
      setError('We could not match this account to the selected role.');
      return;
    }

    if (!user.is_active) {
      setError('This user account is inactive. Please contact the administrator.');
      return;
    }

    setError('');
    router.push({
      pathname: '/dashboard',
      params: { role: selectedRole, email: user.email },
    });
  };

  return (
    <SafeAreaView style={styles.safe} edges={['top', 'bottom']}>
      <KeyboardAvoidingView style={styles.flex} behavior={Platform.OS === 'ios' ? 'padding' : undefined}>
        <ScrollView contentContainerStyle={styles.scroll} keyboardShouldPersistTaps="handled">
          <View style={styles.brandRow}>
            <Image source={require('../assets/brand-mark.png')} style={styles.brandMark} accessibilityLabel="EduFlow logo" />
            <Text style={styles.brandName}>EduFlow</Text>
          </View>
          <View style={styles.hero}>
            <View style={styles.heroOrb} />
            <Text style={styles.eyebrow}>YOUR SCHOOL, IN SYNC</Text>
            <Text style={styles.title}>A brighter way{ '\n' }to run your school.</Text>
            <Text style={styles.subtitle}>Everything your school community needs, all in one place.</Text>
            <View style={styles.heroPill}><View style={styles.liveDot} /><Text style={styles.heroPillText}>Welcome to the new school year</Text></View>
          </View>
          <View style={styles.formCard}>
            <Text style={styles.formTitle}>Sign in to EduFlow</Text>
            <Text style={styles.formCaption}>Use your school account to continue</Text>
            <Text style={styles.label}>EMAIL ADDRESS</Text>
            <View style={styles.inputWrap}><Text style={styles.inputIcon}>✉</Text><TextInput
              accessibilityLabel="Email address"
              style={styles.input}
              value={email}
              onChangeText={(value) => {
                setEmail(value);
                setError('');
              }}
              placeholder="you@school.edu"
              placeholderTextColor="#A4AABC"
              keyboardType="email-address"
              autoCapitalize="none"
              autoCorrect={false}
              textContentType="emailAddress"
              returnKeyType="next"
            /></View>
            <View style={styles.passwordLabel}><Text style={styles.label}>PASSWORD</Text><Pressable accessibilityRole="button" onPress={() => setShowPassword((value) => !value)}><Text style={styles.forgot}>Forgot password?</Text></Pressable></View>
            <View style={styles.inputWrap}><Text style={styles.inputIcon}>⌑</Text><TextInput
              accessibilityLabel="Password"
              style={styles.input}
              value={password}
              onChangeText={(value) => {
                setPassword(value);
                setError('');
              }}
              placeholder="Enter your password"
              placeholderTextColor="#A4AABC"
              secureTextEntry={!showPassword}
              textContentType="password"
              returnKeyType="done"
            /><Pressable accessibilityRole="button" accessibilityLabel={showPassword ? 'Hide password' : 'Show password'} onPress={() => setShowPassword((value) => !value)}><Text style={styles.eye}>◉</Text></Pressable></View>
            <Text style={styles.label}>SIGN IN AS</Text>
            <View style={styles.roleWrap}>
              {roles.map((role) => <Pressable key={role} accessibilityRole="button" accessibilityState={{ selected: selectedRole === role }} onPress={() => setSelectedRole(role)} style={[styles.roleChip, selectedRole === role && styles.roleChipSelected]}><Text style={[styles.roleChipText, selectedRole === role && styles.roleChipTextSelected]}>{role}</Text></Pressable>)}
            </View>
            {error ? <Text style={styles.errorText}>{error}</Text> : null}
            <Pressable accessibilityRole="button" onPress={handleLogin} style={({ pressed }) => [styles.submit, pressed && styles.pressed]}>
              <Text style={styles.submitText}>Sign in</Text>
              <Text style={styles.submitArrow}>→</Text>
            </Pressable>
            <Text style={styles.privacy}>By continuing, you agree to EduFlow’s <Text style={styles.linkText}>Terms</Text> and <Text style={styles.linkText}>Privacy Policy</Text>.</Text>
          </View>
          <Text style={styles.footer}>Made for the people who make school matter.</Text>
        </ScrollView>
      </KeyboardAvoidingView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  flex: { flex: 1 }, safe: { flex: 1, backgroundColor: '#F6F7FB' }, scroll: { flexGrow: 1, paddingHorizontal: 22, paddingTop: 18, paddingBottom: 22 },
  brandRow: { flexDirection: 'row', alignItems: 'center', gap: 10 }, brandMark: { width: 34, height: 34, borderRadius: 10, backgroundColor: '#FFF' }, brandName: { color: '#222643', fontSize: 20, fontWeight: '800', letterSpacing: -0.5 },
  hero: { paddingTop: 40, paddingBottom: 28, position: 'relative', overflow: 'hidden' }, heroOrb: { position: 'absolute', right: -36, top: 22, width: 150, height: 150, borderRadius: 75, backgroundColor: '#ECEBFF' }, eyebrow: { color: '#6059D8', fontSize: 10, fontWeight: '800', letterSpacing: 1.6, marginBottom: 11 }, title: { fontSize: 35, lineHeight: 40, color: '#20243F', fontWeight: '800', letterSpacing: -1.4 }, subtitle: { color: '#747B91', fontSize: 14, lineHeight: 21, maxWidth: 300, marginTop: 11 }, heroPill: { alignSelf: 'flex-start', flexDirection: 'row', alignItems: 'center', gap: 7, backgroundColor: '#E9F7F2', paddingHorizontal: 11, paddingVertical: 8, borderRadius: 20, marginTop: 17 }, liveDot: { width: 7, height: 7, borderRadius: 4, backgroundColor: '#31A979' }, heroPillText: { color: '#2B8261', fontWeight: '700', fontSize: 10 },
  formCard: { backgroundColor: '#FFF', borderRadius: 22, borderWidth: 1, borderColor: '#EEF0F5', padding: 20, shadowColor: '#20243F', shadowOpacity: 0.05, shadowRadius: 18, shadowOffset: { width: 0, height: 8 }, elevation: 2 }, formTitle: { color: '#252943', fontSize: 20, fontWeight: '800' }, formCaption: { color: '#8B91A3', fontSize: 12, marginTop: 5, marginBottom: 21 }, label: { color: '#72798D', fontSize: 9, fontWeight: '800', letterSpacing: 1, marginBottom: 8 }, inputWrap: { minHeight: 49, borderColor: '#E9EBF2', borderWidth: 1, borderRadius: 12, backgroundColor: '#FBFBFD', flexDirection: 'row', alignItems: 'center', paddingHorizontal: 13, marginBottom: 16 }, inputIcon: { color: '#9097A9', fontSize: 17, width: 25 }, input: { flex: 1, minHeight: 48, color: '#252943', fontSize: 13 }, passwordLabel: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center' }, forgot: { fontSize: 10, color: '#625BD6', fontWeight: '700', marginBottom: 8 }, eye: { fontSize: 16, color: '#989EB0', paddingLeft: 8 }, roleWrap: { flexDirection: 'row', flexWrap: 'wrap', gap: 7, marginBottom: 19 }, roleChip: { paddingVertical: 8, paddingHorizontal: 11, borderRadius: 9, borderWidth: 1, borderColor: '#EAECF2', backgroundColor: '#FFF' }, roleChipSelected: { backgroundColor: '#F0EFFF', borderColor: '#C9C6FF' }, roleChipText: { color: '#71788B', fontSize: 10, fontWeight: '600' }, roleChipTextSelected: { color: '#514BCB', fontWeight: '800' }, submit: { flexDirection: 'row', alignItems: 'center', justifyContent: 'center', backgroundColor: '#5B55D9', minHeight: 50, borderRadius: 13, shadowColor: '#5B55D9', shadowOpacity: 0.25, shadowRadius: 10, shadowOffset: { width: 0, height: 5 }, elevation: 3 }, submitText: { color: '#FFF', fontSize: 14, fontWeight: '800' }, submitArrow: { color: '#FFF', fontSize: 18, position: 'absolute', right: 17 }, pressed: { opacity: 0.84, transform: [{ scale: 0.99 }] }, errorText: { color: '#C74949', fontSize: 10, marginBottom: 12 }, privacy: { color: '#A0A5B2', fontSize: 9, lineHeight: 15, textAlign: 'center', marginTop: 13 }, linkText: { color: '#625BD6', fontWeight: '700' }, footer: { textAlign: 'center', color: '#A3A8B6', fontSize: 10, marginTop: 20 },
});
